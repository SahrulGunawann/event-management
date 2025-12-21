<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1LabelVideoRequest extends \Google\Model
{
  public const FEATURE_FEATURE_UNSPECIFIED = 'FEATURE_UNSPECIFIED';
  
  public const FEATURE_CLASSIFICATION = 'CLASSIFICATION';
  
  public const FEATURE_OBJECT_DETECTION = 'OBJECT_DETECTION';
  
  public const FEATURE_OBJECT_TRACKING = 'OBJECT_TRACKING';
  
  public const FEATURE_EVENT = 'EVENT';
  protected $basicConfigType = GoogleCloudDatalabelingV1beta1HumanAnnotationConfig::class;
  protected $basicConfigDataType = '';
  protected $eventConfigType = GoogleCloudDatalabelingV1beta1EventConfig::class;
  protected $eventConfigDataType = '';
  
  public $feature;
  protected $objectDetectionConfigType = GoogleCloudDatalabelingV1beta1ObjectDetectionConfig::class;
  protected $objectDetectionConfigDataType = '';
  protected $objectTrackingConfigType = GoogleCloudDatalabelingV1beta1ObjectTrackingConfig::class;
  protected $objectTrackingConfigDataType = '';
  protected $videoClassificationConfigType = GoogleCloudDatalabelingV1beta1VideoClassificationConfig::class;
  protected $videoClassificationConfigDataType = '';

  
  public function setBasicConfig(GoogleCloudDatalabelingV1beta1HumanAnnotationConfig $basicConfig)
  {
    $this->basicConfig = $basicConfig;
  }
  
  public function getBasicConfig()
  {
    return $this->basicConfig;
  }
  
  public function setEventConfig(GoogleCloudDatalabelingV1beta1EventConfig $eventConfig)
  {
    $this->eventConfig = $eventConfig;
  }
  
  public function getEventConfig()
  {
    return $this->eventConfig;
  }
  
  public function setFeature($feature)
  {
    $this->feature = $feature;
  }
  
  public function getFeature()
  {
    return $this->feature;
  }
  
  public function setObjectDetectionConfig(GoogleCloudDatalabelingV1beta1ObjectDetectionConfig $objectDetectionConfig)
  {
    $this->objectDetectionConfig = $objectDetectionConfig;
  }
  
  public function getObjectDetectionConfig()
  {
    return $this->objectDetectionConfig;
  }
  
  public function setObjectTrackingConfig(GoogleCloudDatalabelingV1beta1ObjectTrackingConfig $objectTrackingConfig)
  {
    $this->objectTrackingConfig = $objectTrackingConfig;
  }
  
  public function getObjectTrackingConfig()
  {
    return $this->objectTrackingConfig;
  }
  
  public function setVideoClassificationConfig(GoogleCloudDatalabelingV1beta1VideoClassificationConfig $videoClassificationConfig)
  {
    $this->videoClassificationConfig = $videoClassificationConfig;
  }
  
  public function getVideoClassificationConfig()
  {
    return $this->videoClassificationConfig;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1LabelVideoRequest::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1LabelVideoRequest');
