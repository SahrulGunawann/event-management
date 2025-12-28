<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1FeatureSelector extends \Google\Model
{
  protected $idMatcherType = GoogleCloudAiplatformV1IdMatcher::class;
  protected $idMatcherDataType = '';

  
  public function setIdMatcher(GoogleCloudAiplatformV1IdMatcher $idMatcher)
  {
    $this->idMatcher = $idMatcher;
  }
  
  public function getIdMatcher()
  {
    return $this->idMatcher;
  }
}


class_alias(GoogleCloudAiplatformV1FeatureSelector::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1FeatureSelector');
