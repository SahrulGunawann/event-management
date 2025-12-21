<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiV1ProcessorType extends \Google\Collection
{
  
  public const LAUNCH_STAGE_LAUNCH_STAGE_UNSPECIFIED = 'LAUNCH_STAGE_UNSPECIFIED';
  
  public const LAUNCH_STAGE_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const LAUNCH_STAGE_PRELAUNCH = 'PRELAUNCH';
  
  public const LAUNCH_STAGE_EARLY_ACCESS = 'EARLY_ACCESS';
  
  public const LAUNCH_STAGE_ALPHA = 'ALPHA';
  
  public const LAUNCH_STAGE_BETA = 'BETA';
  
  public const LAUNCH_STAGE_GA = 'GA';
  
  public const LAUNCH_STAGE_DEPRECATED = 'DEPRECATED';
  protected $collection_key = 'sampleDocumentUris';
  
  public $allowCreation;
  protected $availableLocationsType = GoogleCloudDocumentaiV1ProcessorTypeLocationInfo::class;
  protected $availableLocationsDataType = 'array';
  
  public $category;
  
  public $launchStage;
  
  public $name;
  
  public $sampleDocumentUris;
  
  public $type;

  
  public function setAllowCreation($allowCreation)
  {
    $this->allowCreation = $allowCreation;
  }
  
  public function getAllowCreation()
  {
    return $this->allowCreation;
  }
  
  public function setAvailableLocations($availableLocations)
  {
    $this->availableLocations = $availableLocations;
  }
  
  public function getAvailableLocations()
  {
    return $this->availableLocations;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setLaunchStage($launchStage)
  {
    $this->launchStage = $launchStage;
  }
  
  public function getLaunchStage()
  {
    return $this->launchStage;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSampleDocumentUris($sampleDocumentUris)
  {
    $this->sampleDocumentUris = $sampleDocumentUris;
  }
  
  public function getSampleDocumentUris()
  {
    return $this->sampleDocumentUris;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudDocumentaiV1ProcessorType::class, 'Google_Service_Document_GoogleCloudDocumentaiV1ProcessorType');
