<?php


namespace Google\Service\Bigquery;

class Explanation extends \Google\Model
{
  
  public $attribution;
  
  public $featureName;

  public function setAttribution($attribution)
  {
    $this->attribution = $attribution;
  }
  public function getAttribution()
  {
    return $this->attribution;
  }
  
  public function setFeatureName($featureName)
  {
    $this->featureName = $featureName;
  }
  
  public function getFeatureName()
  {
    return $this->featureName;
  }
}


class_alias(Explanation::class, 'Google_Service_Bigquery_Explanation');
