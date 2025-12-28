<?php


namespace Google\Service\Document;

class GoogleCloudDocumentaiUiv1beta3ProcessorVersion extends \Google\Model
{
  
  public const MODEL_TYPE_MODEL_TYPE_UNSPECIFIED = 'MODEL_TYPE_UNSPECIFIED';
  
  public const MODEL_TYPE_MODEL_TYPE_GENERATIVE = 'MODEL_TYPE_GENERATIVE';
  
  public const MODEL_TYPE_MODEL_TYPE_CUSTOM = 'MODEL_TYPE_CUSTOM';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_DEPLOYED = 'DEPLOYED';
  
  public const STATE_DEPLOYING = 'DEPLOYING';
  
  public const STATE_UNDEPLOYED = 'UNDEPLOYED';
  
  public const STATE_UNDEPLOYING = 'UNDEPLOYING';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_IMPORTING = 'IMPORTING';
  
  public $createTime;
  
  public $deploymentAllowed;
  protected $deprecationInfoType = GoogleCloudDocumentaiUiv1beta3ProcessorVersionDeprecationInfo::class;
  protected $deprecationInfoDataType = '';
  
  public $displayName;
  protected $documentSchemaType = GoogleCloudDocumentaiUiv1beta3DocumentSchema::class;
  protected $documentSchemaDataType = '';
  protected $genAiModelInfoType = GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfo::class;
  protected $genAiModelInfoDataType = '';
  
  public $googleManaged;
  
  public $kmsKeyName;
  
  public $kmsKeyVersionName;
  protected $latestEvaluationType = GoogleCloudDocumentaiUiv1beta3EvaluationReference::class;
  protected $latestEvaluationDataType = '';
  
  public $modelType;
  
  public $name;
  
  public $satisfiesPzi;
  
  public $satisfiesPzs;
  protected $schemaType = GoogleCloudDocumentaiUiv1beta3Schema::class;
  protected $schemaDataType = '';
  
  public $state;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDeploymentAllowed($deploymentAllowed)
  {
    $this->deploymentAllowed = $deploymentAllowed;
  }
  
  public function getDeploymentAllowed()
  {
    return $this->deploymentAllowed;
  }
  
  public function setDeprecationInfo(GoogleCloudDocumentaiUiv1beta3ProcessorVersionDeprecationInfo $deprecationInfo)
  {
    $this->deprecationInfo = $deprecationInfo;
  }
  
  public function getDeprecationInfo()
  {
    return $this->deprecationInfo;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setDocumentSchema(GoogleCloudDocumentaiUiv1beta3DocumentSchema $documentSchema)
  {
    $this->documentSchema = $documentSchema;
  }
  
  public function getDocumentSchema()
  {
    return $this->documentSchema;
  }
  
  public function setGenAiModelInfo(GoogleCloudDocumentaiUiv1beta3ProcessorVersionGenAiModelInfo $genAiModelInfo)
  {
    $this->genAiModelInfo = $genAiModelInfo;
  }
  
  public function getGenAiModelInfo()
  {
    return $this->genAiModelInfo;
  }
  
  public function setGoogleManaged($googleManaged)
  {
    $this->googleManaged = $googleManaged;
  }
  
  public function getGoogleManaged()
  {
    return $this->googleManaged;
  }
  
  public function setKmsKeyName($kmsKeyName)
  {
    $this->kmsKeyName = $kmsKeyName;
  }
  
  public function getKmsKeyName()
  {
    return $this->kmsKeyName;
  }
  
  public function setKmsKeyVersionName($kmsKeyVersionName)
  {
    $this->kmsKeyVersionName = $kmsKeyVersionName;
  }
  
  public function getKmsKeyVersionName()
  {
    return $this->kmsKeyVersionName;
  }
  
  public function setLatestEvaluation(GoogleCloudDocumentaiUiv1beta3EvaluationReference $latestEvaluation)
  {
    $this->latestEvaluation = $latestEvaluation;
  }
  
  public function getLatestEvaluation()
  {
    return $this->latestEvaluation;
  }
  
  public function setModelType($modelType)
  {
    $this->modelType = $modelType;
  }
  
  public function getModelType()
  {
    return $this->modelType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSatisfiesPzi($satisfiesPzi)
  {
    $this->satisfiesPzi = $satisfiesPzi;
  }
  
  public function getSatisfiesPzi()
  {
    return $this->satisfiesPzi;
  }
  
  public function setSatisfiesPzs($satisfiesPzs)
  {
    $this->satisfiesPzs = $satisfiesPzs;
  }
  
  public function getSatisfiesPzs()
  {
    return $this->satisfiesPzs;
  }
  
  public function setSchema(GoogleCloudDocumentaiUiv1beta3Schema $schema)
  {
    $this->schema = $schema;
  }
  
  public function getSchema()
  {
    return $this->schema;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleCloudDocumentaiUiv1beta3ProcessorVersion::class, 'Google_Service_Document_GoogleCloudDocumentaiUiv1beta3ProcessorVersion');
