<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1Analysis extends \Google\Model
{
  protected $analysisResultType = GoogleCloudContactcenterinsightsV1alpha1AnalysisResult::class;
  protected $analysisResultDataType = '';
  protected $annotatorSelectorType = GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelector::class;
  protected $annotatorSelectorDataType = '';
  
  public $createTime;
  
  public $name;
  
  public $requestTime;

  
  public function setAnalysisResult(GoogleCloudContactcenterinsightsV1alpha1AnalysisResult $analysisResult)
  {
    $this->analysisResult = $analysisResult;
  }
  
  public function getAnalysisResult()
  {
    return $this->analysisResult;
  }
  
  public function setAnnotatorSelector(GoogleCloudContactcenterinsightsV1alpha1AnnotatorSelector $annotatorSelector)
  {
    $this->annotatorSelector = $annotatorSelector;
  }
  
  public function getAnnotatorSelector()
  {
    return $this->annotatorSelector;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setRequestTime($requestTime)
  {
    $this->requestTime = $requestTime;
  }
  
  public function getRequestTime()
  {
    return $this->requestTime;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1Analysis::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1Analysis');
