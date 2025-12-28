<?php


namespace Google\Service\DataFusion;

class ServiceData extends \Google\Model
{
  protected $pdType = PersistentDiskData::class;
  protected $pdDataType = '';

  
  public function setPd(PersistentDiskData $pd)
  {
    $this->pd = $pd;
  }
  
  public function getPd()
  {
    return $this->pd;
  }
}


class_alias(ServiceData::class, 'Google_Service_DataFusion_ServiceData');
