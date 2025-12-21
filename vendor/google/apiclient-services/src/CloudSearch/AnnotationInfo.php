<?php


namespace Google\Service\CloudSearch;

class AnnotationInfo extends \Google\Collection
{
  protected $collection_key = 'coannotatorDeviceIds';
  
  public $coannotatorDeviceIds;
  
  public $isActive;

  
  public function setCoannotatorDeviceIds($coannotatorDeviceIds)
  {
    $this->coannotatorDeviceIds = $coannotatorDeviceIds;
  }
  
  public function getCoannotatorDeviceIds()
  {
    return $this->coannotatorDeviceIds;
  }
  
  public function setIsActive($isActive)
  {
    $this->isActive = $isActive;
  }
  
  public function getIsActive()
  {
    return $this->isActive;
  }
}


class_alias(AnnotationInfo::class, 'Google_Service_CloudSearch_AnnotationInfo');
