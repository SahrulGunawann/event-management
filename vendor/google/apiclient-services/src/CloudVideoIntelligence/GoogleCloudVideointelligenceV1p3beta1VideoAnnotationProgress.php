<?php


namespace Google\Service\CloudVideoIntelligence;

class GoogleCloudVideointelligenceV1p3beta1VideoAnnotationProgress extends \Google\Model
{
  
  public const FEATURE_FEATURE_UNSPECIFIED = 'FEATURE_UNSPECIFIED';
  
  public const FEATURE_LABEL_DETECTION = 'LABEL_DETECTION';
  
  public const FEATURE_SHOT_CHANGE_DETECTION = 'SHOT_CHANGE_DETECTION';
  
  public const FEATURE_EXPLICIT_CONTENT_DETECTION = 'EXPLICIT_CONTENT_DETECTION';
  
  public const FEATURE_FACE_DETECTION = 'FACE_DETECTION';
  
  public const FEATURE_SPEECH_TRANSCRIPTION = 'SPEECH_TRANSCRIPTION';
  
  public const FEATURE_TEXT_DETECTION = 'TEXT_DETECTION';
  
  public const FEATURE_OBJECT_TRACKING = 'OBJECT_TRACKING';
  
  public const FEATURE_LOGO_RECOGNITION = 'LOGO_RECOGNITION';
  
  public const FEATURE_CELEBRITY_RECOGNITION = 'CELEBRITY_RECOGNITION';
  
  public const FEATURE_PERSON_DETECTION = 'PERSON_DETECTION';
  protected $exportStatusType = GoogleCloudVideointelligenceV1p3beta1ExportToOutputUriStatus::class;
  protected $exportStatusDataType = '';
  
  public $feature;
  
  public $inputUri;
  
  public $progressPercent;
  protected $segmentType = GoogleCloudVideointelligenceV1p3beta1VideoSegment::class;
  protected $segmentDataType = '';
  
  public $startTime;
  
  public $updateTime;

  
  public function setExportStatus(GoogleCloudVideointelligenceV1p3beta1ExportToOutputUriStatus $exportStatus)
  {
    $this->exportStatus = $exportStatus;
  }
  
  public function getExportStatus()
  {
    return $this->exportStatus;
  }
  
  public function setFeature($feature)
  {
    $this->feature = $feature;
  }
  
  public function getFeature()
  {
    return $this->feature;
  }
  
  public function setInputUri($inputUri)
  {
    $this->inputUri = $inputUri;
  }
  
  public function getInputUri()
  {
    return $this->inputUri;
  }
  
  public function setProgressPercent($progressPercent)
  {
    $this->progressPercent = $progressPercent;
  }
  
  public function getProgressPercent()
  {
    return $this->progressPercent;
  }
  
  public function setSegment(GoogleCloudVideointelligenceV1p3beta1VideoSegment $segment)
  {
    $this->segment = $segment;
  }
  
  public function getSegment()
  {
    return $this->segment;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudVideointelligenceV1p3beta1VideoAnnotationProgress::class, 'Google_Service_CloudVideoIntelligence_GoogleCloudVideointelligenceV1p3beta1VideoAnnotationProgress');
