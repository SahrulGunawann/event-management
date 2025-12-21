<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1ComputeEnvironmentScoresRequestFilter extends \Google\Model
{
  
  public $scorePath;

  
  public function setScorePath($scorePath)
  {
    $this->scorePath = $scorePath;
  }
  
  public function getScorePath()
  {
    return $this->scorePath;
  }
}


class_alias(GoogleCloudApigeeV1ComputeEnvironmentScoresRequestFilter::class, 'Google_Service_Apigee_GoogleCloudApigeeV1ComputeEnvironmentScoresRequestFilter');
