<?php


namespace Google\Service\CloudSearch;

class Presenter extends \Google\Collection
{
  protected $collection_key = 'copresenterDeviceIds';
  protected $annotationInfoType = AnnotationInfo::class;
  protected $annotationInfoDataType = '';
  
  public $byDeviceId;
  
  public $copresenterDeviceIds;
  
  public $presenterDeviceId;

  
  public function setAnnotationInfo(AnnotationInfo $annotationInfo)
  {
    $this->annotationInfo = $annotationInfo;
  }
  
  public function getAnnotationInfo()
  {
    return $this->annotationInfo;
  }
  
  public function setByDeviceId($byDeviceId)
  {
    $this->byDeviceId = $byDeviceId;
  }
  
  public function getByDeviceId()
  {
    return $this->byDeviceId;
  }
  
  public function setCopresenterDeviceIds($copresenterDeviceIds)
  {
    $this->copresenterDeviceIds = $copresenterDeviceIds;
  }
  
  public function getCopresenterDeviceIds()
  {
    return $this->copresenterDeviceIds;
  }
  
  public function setPresenterDeviceId($presenterDeviceId)
  {
    $this->presenterDeviceId = $presenterDeviceId;
  }
  
  public function getPresenterDeviceId()
  {
    return $this->presenterDeviceId;
  }
}


class_alias(Presenter::class, 'Google_Service_CloudSearch_Presenter');
