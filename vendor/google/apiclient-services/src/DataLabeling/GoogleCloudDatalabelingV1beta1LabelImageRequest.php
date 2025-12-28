<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1LabelImageRequest extends \Google\Model
{
  public const FEATURE_FEATURE_UNSPECIFIED = 'FEATURE_UNSPECIFIED';
  
  public const FEATURE_CLASSIFICATION = 'CLASSIFICATION';
  
  public const FEATURE_BOUNDING_BOX = 'BOUNDING_BOX';
  
  public const FEATURE_ORIENTED_BOUNDING_BOX = 'ORIENTED_BOUNDING_BOX';
  
  public const FEATURE_BOUNDING_POLY = 'BOUNDING_POLY';
  
  public const FEATURE_POLYLINE = 'POLYLINE';
  
  public const FEATURE_SEGMENTATION = 'SEGMENTATION';
  protected $basicConfigType = GoogleCloudDatalabelingV1beta1HumanAnnotationConfig::class;
  protected $basicConfigDataType = '';
  protected $boundingPolyConfigType = GoogleCloudDatalabelingV1beta1BoundingPolyConfig::class;
  protected $boundingPolyConfigDataType = '';
  
  public $feature;
  protected $imageClassificationConfigType = GoogleCloudDatalabelingV1beta1ImageClassificationConfig::class;
  protected $imageClassificationConfigDataType = '';
  protected $polylineConfigType = GoogleCloudDatalabelingV1beta1PolylineConfig::class;
  protected $polylineConfigDataType = '';
  protected $segmentationConfigType = GoogleCloudDatalabelingV1beta1SegmentationConfig::class;
  protected $segmentationConfigDataType = '';

  
  public function setBasicConfig(GoogleCloudDatalabelingV1beta1HumanAnnotationConfig $basicConfig)
  {
    $this->basicConfig = $basicConfig;
  }
  
  public function getBasicConfig()
  {
    return $this->basicConfig;
  }
  
  public function setBoundingPolyConfig(GoogleCloudDatalabelingV1beta1BoundingPolyConfig $boundingPolyConfig)
  {
    $this->boundingPolyConfig = $boundingPolyConfig;
  }
  
  public function getBoundingPolyConfig()
  {
    return $this->boundingPolyConfig;
  }
  
  public function setFeature($feature)
  {
    $this->feature = $feature;
  }
  
  public function getFeature()
  {
    return $this->feature;
  }
  
  public function setImageClassificationConfig(GoogleCloudDatalabelingV1beta1ImageClassificationConfig $imageClassificationConfig)
  {
    $this->imageClassificationConfig = $imageClassificationConfig;
  }
  
  public function getImageClassificationConfig()
  {
    return $this->imageClassificationConfig;
  }
  
  public function setPolylineConfig(GoogleCloudDatalabelingV1beta1PolylineConfig $polylineConfig)
  {
    $this->polylineConfig = $polylineConfig;
  }
  
  public function getPolylineConfig()
  {
    return $this->polylineConfig;
  }
  
  public function setSegmentationConfig(GoogleCloudDatalabelingV1beta1SegmentationConfig $segmentationConfig)
  {
    $this->segmentationConfig = $segmentationConfig;
  }
  
  public function getSegmentationConfig()
  {
    return $this->segmentationConfig;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1LabelImageRequest::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1LabelImageRequest');
