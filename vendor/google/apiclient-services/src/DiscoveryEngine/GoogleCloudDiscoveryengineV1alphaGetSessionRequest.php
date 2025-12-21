<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaGetSessionRequest extends \Google\Model
{
  
  public $includeAnswerDetails;
  
  public $name;

  
  public function setIncludeAnswerDetails($includeAnswerDetails)
  {
    $this->includeAnswerDetails = $includeAnswerDetails;
  }
  
  public function getIncludeAnswerDetails()
  {
    return $this->includeAnswerDetails;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudDiscoveryengineV1alphaGetSessionRequest::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaGetSessionRequest');
