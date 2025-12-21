<?php


namespace Google\Service\AndroidManagement;

class EuiccChipInfo extends \Google\Model
{
  
  public $eid;

  
  public function setEid($eid)
  {
    $this->eid = $eid;
  }
  
  public function getEid()
  {
    return $this->eid;
  }
}


class_alias(EuiccChipInfo::class, 'Google_Service_AndroidManagement_EuiccChipInfo');
