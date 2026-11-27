<?php
function mobileNumber($v){$v=(string)$v;if(!preg_match('/^[6-9][0-9]{9}$/D',$v))fail('Enter a valid Indian mobile number');return $v;}
function customerAuth($body,$create=false){$m=mobileNumber($body['mobile']??'');$pin=(string)($body['pin']??'');if(!preg_match('/^[0-9]{6}$/D',$pin))fail('Enter a 6-digit account PIN');if($create)query('INSERT IGNORE INTO customers(mobile,pin_hash) VALUES(?,?)',[$m,password_hash($pin,PASSWORD_DEFAULT)]);$r=query('SELECT pin_hash FROM customers WHERE mobile=?'.($create?' FOR UPDATE':''),[$m])->fetch();if(!$r||!password_verify($pin,$r['pin_hash'])){usleep(350000);throw new RuntimeException('Invalid mobile or PIN',401);}return $m;}
function wallet($m){
 $entries=query('SELECT * FROM wallet_entries WHERE mobile=? ORDER BY id DESC',[$m])->fetchAll();
 $p=0;$a=0;$n=0;$since=0;$last=false;$withdrawn=0;
 foreach($entries as $e){$p+=(int)$e['points'];$a+=(int)$e['amount_paise'];if($e['kind']==='WITHDRAWAL'){$last=true;$withdrawn-=(int)$e['amount_paise'];}if($e['kind']==='QR'){$n++;if(!$last)$since++;}}
 $level=$n>=30?'Diamond':($n>=15?'Gold':($n>=5?'Silver':'Bronze'));
 return ['mobile'=>substr($m,-4),'points'=>$p,'amount_paise'=>$a,'purchases'=>$n,'level'=>$level,'entries'=>$entries,'claims_since_withdrawal'=>$since,'withdrawn_paise'=>$withdrawn,'withdrawal_unlocked'=>$n>=2,'can_withdraw'=>$n>=2&&$a>0];
}
function credit($m,$id,$r){query("INSERT INTO wallet_entries(mobile,redemption_id,kind,points,amount_paise) VALUES(?,?,'QR',?,?)",[$m,$id,$r['points'],$r['amount_paise']]);$c=query('SELECT ca.* FROM campaigns ca JOIN batch_links bl ON bl.campaign_id=ca.id WHERE bl.batch_id=?',[$r['batch_id']])->fetch();$bonus=0;if($c&&$c['milestone_every']>0&&$c['milestone_paise']>0){$n=query('SELECT COUNT(*) FROM redemptions r JOIN codes co ON co.id=r.code_id JOIN batch_links bl ON bl.batch_id=co.batch_id JOIN wallet_entries w ON w.redemption_id=r.id AND w.kind=\'QR\' WHERE r.mobile=? AND bl.campaign_id=?',[$m,$c['id']])->fetchColumn();if($n%$c['milestone_every']===0){$bonus=(int)$c['milestone_paise'];query("INSERT INTO wallet_entries(mobile,redemption_id,kind,points,amount_paise) VALUES(?,?,'MILESTONE',?,?)",[$m,$id,(int)round($bonus*$c['rate']/100),$bonus]);}}$n=(int)query("SELECT COUNT(*) FROM wallet_entries WHERE mobile=? AND kind='QR'",[$m])->fetchColumn();
 $percent=$n>30?50:($n>15?25:($n>5?10:0));
 $tier=(int)round((int)$r['amount_paise']*$percent/100);
 $level=[5=>2000,15=>5000,30=>10000][$n]??0;
 $rate=$c?(int)$c['rate']:(int)query('SELECT points_per_rupee FROM settings WHERE id=1')->fetchColumn();
 foreach(['TIER_BONUS'=>$tier,'LEVEL_BONUS'=>$level] as $kind=>$value){if($value>0)query('INSERT INTO wallet_entries(mobile,redemption_id,kind,points,amount_paise) VALUES(?,?,?,?,?)',[$m,$id,$kind,(int)round($value*$rate/100),$value]);}
 return ['milestone'=>$bonus,'tier'=>$tier,'level'=>$level];}
function textField($b,$k,$max=120){$v=trim((string)($b[$k]??''));if(!$v||strlen($v)>$max)fail('Invalid '.$k);return $v;}
function intField($b,$k,$min,$max){$v=$b[$k]??null;if(!integer($v,$min,$max))fail('Invalid '.$k);return $v;}
function dayField($b,$k){$v=(string)($b[$k]??'');$d=DateTimeImmutable::createFromFormat('!Y-m-d',$v);if(!$d||$d->format('Y-m-d')!==$v)fail('Invalid '.$k);return $v;}
function extraRoutes($route,$method,$body){global $db;
if($route==='/customer/wallet'&&$method==='POST')out(wallet(customerAuth($body)));
if($route==='/customer/withdraw'&&$method==='POST'){
 $m=customerAuth($body);$db->beginTransaction();
 query('SELECT mobile FROM customers WHERE mobile=? FOR UPDATE',[$m])->fetch();
 $w=wallet($m);
 if(!$w['can_withdraw']){$db->rollBack();fail('Claim two lifetime product rewards and have a positive balance before withdrawing.',409);}
 // Withdraw the full balance only. Customer row lock serializes claims and withdrawals.
 query("INSERT INTO wallet_entries(mobile,redemption_id,kind,points,amount_paise,created_at) VALUES(?,NULL,'WITHDRAWAL',?,?,UTC_TIMESTAMP())",[$m,-$w['points'],-$w['amount_paise']]);
 $id=$db->lastInsertId();$result=wallet($m);$db->commit();out(['id'=>$id,'withdrawn_paise'=>$w['amount_paise'],'wallet'=>$result,'mode'=>'simulation']);
}

if($route==='/admin/loyalty'&&$method==='GET')out(['products'=>query('SELECT * FROM products ORDER BY id DESC')->fetchAll(),'manufacturing'=>query('SELECT m.*,p.name product,(SELECT COALESCE(SUM(b.quantity),0) FROM batch_links l JOIN batches b ON b.id=l.batch_id WHERE l.manufacturing_id=m.id) allocated FROM manufacturing m JOIN products p ON p.id=m.product_id ORDER BY m.id DESC')->fetchAll(),'campaigns'=>query('SELECT c.*,(SELECT COALESCE(SUM(reserved_paise),0) FROM batch_links WHERE campaign_id=c.id) reserved,(SELECT COALESCE(SUM(w.amount_paise),0) FROM wallet_entries w JOIN redemptions r ON r.id=w.redemption_id JOIN codes co ON co.id=r.code_id JOIN batch_links l ON l.batch_id=co.batch_id WHERE l.campaign_id=c.id AND w.kind IN (\'QR\',\'MILESTONE\')) credited FROM campaigns c ORDER BY id DESC')->fetchAll(),'customers'=>query("SELECT c.mobile,COALESCE(SUM(w.amount_paise),0) amount_paise,COALESCE(SUM(w.points),0) points,COUNT(CASE WHEN w.kind='QR' THEN 1 END) purchases,COALESCE(SUM(CASE WHEN w.kind='WITHDRAWAL' THEN -w.amount_paise ELSE 0 END),0) withdrawn_paise FROM customers c LEFT JOIN wallet_entries w ON w.mobile=c.mobile GROUP BY c.mobile ORDER BY purchases DESC")->fetchAll(),'loyalty_bonus_paise'=>query("SELECT COALESCE(SUM(amount_paise),0) FROM wallet_entries WHERE kind IN ('TIER_BONUS','LEVEL_BONUS')")->fetchColumn(),'links'=>query('SELECT * FROM batch_links')->fetchAll()]);
if($method!=='POST')return;
if($route==='/admin/products'){query('INSERT INTO products(sku,name,price_paise) VALUES(?,?,?)',[textField($body,'sku',60),textField($body,'name'),intField($body,'price_paise',0,100000000)]);out(['ok'=>true]);}
if($route==='/admin/manufacturing'){query('INSERT INTO manufacturing(product_id,lot,manufactured,quantity) VALUES(?,?,?,?)',[intField($body,'product_id',1,2147483647),textField($body,'lot',80),dayField($body,'manufactured'),intField($body,'quantity',1,1000000)]);out(['ok'=>true]);}
if($route==='/admin/campaigns'){$start=dayField($body,'starts');$end=dayField($body,'ends');if($end<$start)fail('End must follow start');query('INSERT INTO campaigns(name,starts,ends,budget_paise,points,rate,milestone_every,milestone_paise) VALUES(?,?,?,?,?,?,?,?)',[textField($body,'name'),$start,$end,intField($body,'budget_paise',1,2000000000),intField($body,'points',1,100000),query('SELECT points_per_rupee FROM settings WHERE id=1')->fetchColumn(),intField($body,'milestone_every',1,1000),intField($body,'milestone_paise',0,1000000)]);out(['ok'=>true]);}
}
