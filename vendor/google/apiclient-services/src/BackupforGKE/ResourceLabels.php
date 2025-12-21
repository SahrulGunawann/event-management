<?php


namespace Google\Service\BackupforGKE;

class ResourceLabels extends \Google\Collection
{
  protected $collection_key = 'resourceLabels';
  protected $resourceLabelsType = Label::class;
  protected $resourceLabelsDataType = 'array';

  
  public function setResourceLabels($resourceLabels)
  {
    $this->resourceLabels = $resourceLabels;
  }
  
  public function getResourceLabels()
  {
    return $this->resourceLabels;
  }
}


class_alias(ResourceLabels::class, 'Google_Service_BackupforGKE_ResourceLabels');
