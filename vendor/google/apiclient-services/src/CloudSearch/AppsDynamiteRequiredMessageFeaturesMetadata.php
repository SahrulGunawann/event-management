<?php


namespace Google\Service\CloudSearch;

class AppsDynamiteRequiredMessageFeaturesMetadata extends \Google\Collection
{
  protected $collection_key = 'requiredFeatures';
  
  public $requiredFeatures;

  
  public function setRequiredFeatures($requiredFeatures)
  {
    $this->requiredFeatures = $requiredFeatures;
  }
  
  public function getRequiredFeatures()
  {
    return $this->requiredFeatures;
  }
}


class_alias(AppsDynamiteRequiredMessageFeaturesMetadata::class, 'Google_Service_CloudSearch_AppsDynamiteRequiredMessageFeaturesMetadata');
