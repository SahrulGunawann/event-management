<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1PublisherModel extends \Google\Collection
{
  
  public const LAUNCH_STAGE_LAUNCH_STAGE_UNSPECIFIED = 'LAUNCH_STAGE_UNSPECIFIED';
  
  public const LAUNCH_STAGE_EXPERIMENTAL = 'EXPERIMENTAL';
  
  public const LAUNCH_STAGE_PRIVATE_PREVIEW = 'PRIVATE_PREVIEW';
  
  public const LAUNCH_STAGE_PUBLIC_PREVIEW = 'PUBLIC_PREVIEW';
  
  public const LAUNCH_STAGE_GA = 'GA';
  
  public const OPEN_SOURCE_CATEGORY_OPEN_SOURCE_CATEGORY_UNSPECIFIED = 'OPEN_SOURCE_CATEGORY_UNSPECIFIED';
  
  public const OPEN_SOURCE_CATEGORY_PROPRIETARY = 'PROPRIETARY';
  
  public const OPEN_SOURCE_CATEGORY_GOOGLE_OWNED_OSS_WITH_GOOGLE_CHECKPOINT = 'GOOGLE_OWNED_OSS_WITH_GOOGLE_CHECKPOINT';
  
  public const OPEN_SOURCE_CATEGORY_THIRD_PARTY_OWNED_OSS_WITH_GOOGLE_CHECKPOINT = 'THIRD_PARTY_OWNED_OSS_WITH_GOOGLE_CHECKPOINT';
  
  public const OPEN_SOURCE_CATEGORY_GOOGLE_OWNED_OSS = 'GOOGLE_OWNED_OSS';
  
  public const OPEN_SOURCE_CATEGORY_THIRD_PARTY_OWNED_OSS = 'THIRD_PARTY_OWNED_OSS';
  
  public const VERSION_STATE_VERSION_STATE_UNSPECIFIED = 'VERSION_STATE_UNSPECIFIED';
  
  public const VERSION_STATE_VERSION_STATE_STABLE = 'VERSION_STATE_STABLE';
  
  public const VERSION_STATE_VERSION_STATE_UNSTABLE = 'VERSION_STATE_UNSTABLE';
  protected $collection_key = 'frameworks';
  
  public $frameworks;
  
  public $launchStage;
  
  public $name;
  
  public $openSourceCategory;
  protected $predictSchemataType = GoogleCloudAiplatformV1PredictSchemata::class;
  protected $predictSchemataDataType = '';
  
  public $publisherModelTemplate;
  protected $supportedActionsType = GoogleCloudAiplatformV1PublisherModelCallToAction::class;
  protected $supportedActionsDataType = '';
  
  public $versionId;
  
  public $versionState;

  
  public function setFrameworks($frameworks)
  {
    $this->frameworks = $frameworks;
  }
  
  public function getFrameworks()
  {
    return $this->frameworks;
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
  
  public function setOpenSourceCategory($openSourceCategory)
  {
    $this->openSourceCategory = $openSourceCategory;
  }
  
  public function getOpenSourceCategory()
  {
    return $this->openSourceCategory;
  }
  
  public function setPredictSchemata(GoogleCloudAiplatformV1PredictSchemata $predictSchemata)
  {
    $this->predictSchemata = $predictSchemata;
  }
  
  public function getPredictSchemata()
  {
    return $this->predictSchemata;
  }
  
  public function setPublisherModelTemplate($publisherModelTemplate)
  {
    $this->publisherModelTemplate = $publisherModelTemplate;
  }
  
  public function getPublisherModelTemplate()
  {
    return $this->publisherModelTemplate;
  }
  
  public function setSupportedActions(GoogleCloudAiplatformV1PublisherModelCallToAction $supportedActions)
  {
    $this->supportedActions = $supportedActions;
  }
  
  public function getSupportedActions()
  {
    return $this->supportedActions;
  }
  
  public function setVersionId($versionId)
  {
    $this->versionId = $versionId;
  }
  
  public function getVersionId()
  {
    return $this->versionId;
  }
  
  public function setVersionState($versionState)
  {
    $this->versionState = $versionState;
  }
  
  public function getVersionState()
  {
    return $this->versionState;
  }
}


class_alias(GoogleCloudAiplatformV1PublisherModel::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1PublisherModel');
