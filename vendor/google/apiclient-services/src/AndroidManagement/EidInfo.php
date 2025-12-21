<?php


namespace Google\Service\AndroidManagement;

class EidInfo extends \Google\Collection
{
  protected $collection_key = 'eids';
  protected $eidsType = Eid::class;
  protected $eidsDataType = 'array';

  
  public function setEids($eids)
  {
    $this->eids = $eids;
  }
  
  public function getEids()
  {
    return $this->eids;
  }
}


class_alias(EidInfo::class, 'Google_Service_AndroidManagement_EidInfo');
