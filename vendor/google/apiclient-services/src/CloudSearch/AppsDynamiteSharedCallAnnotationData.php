<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteSharedCallAnnotationData extends \Google\Model
{
  
  public $callEndedTimestamp;
  protected $callMetadataType = AppsDynamiteSharedCallMetadata::class;
  protected $callMetadataDataType = '';
  
  public $callStatus;

  
  public function setCallEndedTimestamp($callEndedTimestamp)
  {
    $this->callEndedTimestamp = $callEndedTimestamp;
  }
  
  public function getCallEndedTimestamp()
  {
    return $this->callEndedTimestamp;
  }
  
  public function setCallMetadata(AppsDynamiteSharedCallMetadata $callMetadata)
  {
    $this->callMetadata = $callMetadata;
  }
  
  public function getCallMetadata()
  {
    return $this->callMetadata;
  }
  
  public function setCallStatus($callStatus)
  {
    $this->callStatus = $callStatus;
  }
  
  public function getCallStatus()
  {
    return $this->callStatus;
  }
}


class_alias(AppsDynamiteSharedCallAnnotationData::class, 'Google_Service_CloudSearch_AppsDynamiteSharedCallAnnotationData');
