<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2ModelServingConfigList extends \Google\Collection
{
  protected $collection_key = 'servingConfigIds';
  
  public $servingConfigIds;

  
  public function setServingConfigIds($servingConfigIds)
  {
    $this->servingConfigIds = $servingConfigIds;
  }
  
  public function getServingConfigIds()
  {
    return $this->servingConfigIds;
  }
}


class_alias(GoogleCloudRetailV2ModelServingConfigList::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2ModelServingConfigList');
