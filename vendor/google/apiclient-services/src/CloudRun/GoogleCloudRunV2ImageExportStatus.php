<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2ImageExportStatus extends \Google\Model
{
  
  public const EXPORT_JOB_STATE_EXPORT_JOB_STATE_UNSPECIFIED = 'EXPORT_JOB_STATE_UNSPECIFIED';
  
  public const EXPORT_JOB_STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const EXPORT_JOB_STATE_FINISHED = 'FINISHED';
  
  public $exportJobState;
  
  public $exportedImageDigest;
  protected $statusType = UtilStatusProto::class;
  protected $statusDataType = '';
  
  public $tag;

  
  public function setExportJobState($exportJobState)
  {
    $this->exportJobState = $exportJobState;
  }
  
  public function getExportJobState()
  {
    return $this->exportJobState;
  }
  
  public function setExportedImageDigest($exportedImageDigest)
  {
    $this->exportedImageDigest = $exportedImageDigest;
  }
  
  public function getExportedImageDigest()
  {
    return $this->exportedImageDigest;
  }
  
  public function setStatus(UtilStatusProto $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
}


class_alias(GoogleCloudRunV2ImageExportStatus::class, 'Google_Service_CloudRun_GoogleCloudRunV2ImageExportStatus');
