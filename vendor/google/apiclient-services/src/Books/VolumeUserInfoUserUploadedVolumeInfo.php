<?php


namespace Google\Service\Books;

class VolumeUserInfoUserUploadedVolumeInfo extends \Google\Model
{
  
  public $processingState;

  
  public function setProcessingState($processingState)
  {
    $this->processingState = $processingState;
  }
  
  public function getProcessingState()
  {
    return $this->processingState;
  }
}


class_alias(VolumeUserInfoUserUploadedVolumeInfo::class, 'Google_Service_Books_VolumeUserInfoUserUploadedVolumeInfo');
