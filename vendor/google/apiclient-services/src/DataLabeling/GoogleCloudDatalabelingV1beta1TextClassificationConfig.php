<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1TextClassificationConfig extends \Google\Model
{
  
  public $allowMultiLabel;
  
  public $annotationSpecSet;
  protected $sentimentConfigType = GoogleCloudDatalabelingV1beta1SentimentConfig::class;
  protected $sentimentConfigDataType = '';

  
  public function setAllowMultiLabel($allowMultiLabel)
  {
    $this->allowMultiLabel = $allowMultiLabel;
  }
  
  public function getAllowMultiLabel()
  {
    return $this->allowMultiLabel;
  }
  
  public function setAnnotationSpecSet($annotationSpecSet)
  {
    $this->annotationSpecSet = $annotationSpecSet;
  }
  
  public function getAnnotationSpecSet()
  {
    return $this->annotationSpecSet;
  }
  
  public function setSentimentConfig(GoogleCloudDatalabelingV1beta1SentimentConfig $sentimentConfig)
  {
    $this->sentimentConfig = $sentimentConfig;
  }
  
  public function getSentimentConfig()
  {
    return $this->sentimentConfig;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1TextClassificationConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1TextClassificationConfig');
