<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1DataUpdateAction extends \Google\Model
{
  
  public $entries;

  
  public function setEntries($entries)
  {
    $this->entries = $entries;
  }
  
  public function getEntries()
  {
    return $this->entries;
  }
}


class_alias(GoogleCloudContentwarehouseV1DataUpdateAction::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1DataUpdateAction');
