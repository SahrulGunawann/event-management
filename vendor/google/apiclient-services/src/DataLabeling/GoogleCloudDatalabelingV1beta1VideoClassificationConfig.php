<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1VideoClassificationConfig extends \Google\Collection
{
  protected $collection_key = 'annotationSpecSetConfigs';
  protected $annotationSpecSetConfigsType = GoogleCloudDatalabelingV1beta1AnnotationSpecSetConfig::class;
  protected $annotationSpecSetConfigsDataType = 'array';
  
  public $applyShotDetection;

  
  public function setAnnotationSpecSetConfigs($annotationSpecSetConfigs)
  {
    $this->annotationSpecSetConfigs = $annotationSpecSetConfigs;
  }
  
  public function getAnnotationSpecSetConfigs()
  {
    return $this->annotationSpecSetConfigs;
  }
  
  public function setApplyShotDetection($applyShotDetection)
  {
    $this->applyShotDetection = $applyShotDetection;
  }
  
  public function getApplyShotDetection()
  {
    return $this->applyShotDetection;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1VideoClassificationConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1VideoClassificationConfig');
