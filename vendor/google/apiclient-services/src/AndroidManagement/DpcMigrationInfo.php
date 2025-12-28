<?php


namespace Google\Service\AndroidManagement;

class DpcMigrationInfo extends \Google\Model
{
  
  public $additionalData;
  
  public $previousDpc;

  
  public function setAdditionalData($additionalData)
  {
    $this->additionalData = $additionalData;
  }
  
  public function getAdditionalData()
  {
    return $this->additionalData;
  }
  
  public function setPreviousDpc($previousDpc)
  {
    $this->previousDpc = $previousDpc;
  }
  
  public function getPreviousDpc()
  {
    return $this->previousDpc;
  }
}


class_alias(DpcMigrationInfo::class, 'Google_Service_AndroidManagement_DpcMigrationInfo');
