<?php
// Isolated wallet calculation test; no DB connection and no production data.
require __DIR__.'/../loyalty.php';
$rows=[];
function query($sql,$args=[]){global $rows;return new class($rows){function __construct(private array $rows){}function fetchAll(){return $this->rows;}};}
function entry($kind,$paise,$points){return ['kind'=>$kind,'amount_paise'=>$paise,'points'=>$points];}
function check($name,$expected,$actual){if($expected!==$actual){fwrite(STDERR,"FAIL $name\n");exit(1);}echo "PASS $name\n";}
$rows=[entry('QR',1000,100)];$w=wallet('9000000000');check('first claim locked',false,$w['can_withdraw']);check('first balance',1000,$w['amount_paise']);
$rows=[entry('QR',1000,100),...$rows];$w=wallet('9000000000');check('second claim unlock',true,$w['can_withdraw']);check('second balance',2000,$w['amount_paise']);
$rows=[entry('WITHDRAWAL',-2000,-200),...$rows];$w=wallet('9000000000');check('empty wallet blocks withdrawal',false,$w['can_withdraw']);check('unlock persists',true,$w['withdrawal_unlocked']);check('zero balance',0,$w['amount_paise']);check('withdrawn total',2000,$w['withdrawn_paise']);
$rows=[entry('QR',1000,100),...$rows];$w=wallet('9000000000');check('third claim immediately withdrawable',true,$w['can_withdraw']);check('lifetime count',3,$w['purchases']);
foreach([5=>'Silver',15=>'Gold',30=>'Diamond'] as $n=>$tier){$rows=array_fill(0,$n,entry('QR',1000,100));check("tier $n",$tier,wallet('9000000000')['level']);}
