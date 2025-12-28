<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoTaskMetadata extends \Google\Collection
{
  public const CATEGORY_UNSPECIFIED_CATEGORY = 'UNSPECIFIED_CATEGORY';
  public const CATEGORY_CUSTOM = 'CUSTOM';
  public const CATEGORY_FLOW_CONTROL = 'FLOW_CONTROL';
  public const CATEGORY_DATA_MANIPULATION = 'DATA_MANIPULATION';
  public const CATEGORY_SCRIPTING = 'SCRIPTING';
  public const CATEGORY_CONNECTOR = 'CONNECTOR';
  
  public const CATEGORY_HIDDEN = 'HIDDEN';
  
  public const CATEGORY_CLOUD_SYSTEMS = 'CLOUD_SYSTEMS';
  
  public const CATEGORY_CUSTOM_TASK_TEMPLATE = 'CUSTOM_TASK_TEMPLATE';
  
  public const CATEGORY_TASK_RECOMMENDATIONS = 'TASK_RECOMMENDATIONS';
  
  public const DEFAULT_JSON_VALIDATION_OPTION_UNSPECIFIED_JSON_VALIDATION_OPTION = 'UNSPECIFIED_JSON_VALIDATION_OPTION';
  
  public const DEFAULT_JSON_VALIDATION_OPTION_SKIP = 'SKIP';
  
  public const DEFAULT_JSON_VALIDATION_OPTION_PRE_EXECUTION = 'PRE_EXECUTION';
  
  public const DEFAULT_JSON_VALIDATION_OPTION_POST_EXECUTION = 'POST_EXECUTION';
  
  public const DEFAULT_JSON_VALIDATION_OPTION_PRE_POST_EXECUTION = 'PRE_POST_EXECUTION';
  public const EXTERNAL_CATEGORY_UNSPECIFIED_EXTERNAL_CATEGORY = 'UNSPECIFIED_EXTERNAL_CATEGORY';
  public const EXTERNAL_CATEGORY_CORE = 'CORE';
  public const EXTERNAL_CATEGORY_CONNECTORS = 'CONNECTORS';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_HTTP = 'EXTERNAL_HTTP';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_INTEGRATION_SERVICES = 'EXTERNAL_INTEGRATION_SERVICES';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_CUSTOMER_ACTIONS = 'EXTERNAL_CUSTOMER_ACTIONS';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_FLOW_CONTROL = 'EXTERNAL_FLOW_CONTROL';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_WORKSPACE = 'EXTERNAL_WORKSPACE';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_SECURITY = 'EXTERNAL_SECURITY';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_DATABASES = 'EXTERNAL_DATABASES';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_ANALYTICS = 'EXTERNAL_ANALYTICS';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_BYOC = 'EXTERNAL_BYOC';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_BYOT = 'EXTERNAL_BYOT';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_ARTIFICIAL_INTELIGENCE = 'EXTERNAL_ARTIFICIAL_INTELIGENCE';
  
  public const EXTERNAL_CATEGORY_EXTERNAL_DATA_MANIPULATION = 'EXTERNAL_DATA_MANIPULATION';
  
  public const STATUS_UNSPECIFIED_STATUS = 'UNSPECIFIED_STATUS';
  
  public const STATUS_DEFAULT_INACTIVE = 'DEFAULT_INACTIVE';
  
  public const STATUS_ACTIVE = 'ACTIVE';
  public const SYSTEM_UNSPECIFIED_SYSTEM = 'UNSPECIFIED_SYSTEM';
  public const SYSTEM_GENERIC = 'GENERIC';
  public const SYSTEM_BUGANIZER = 'BUGANIZER';
  public const SYSTEM_SALESFORCE = 'SALESFORCE';
  public const SYSTEM_CLOUD_SQL = 'CLOUD_SQL';
  public const SYSTEM_PLX = 'PLX';
  public const SYSTEM_SHEETS = 'SHEETS';
  public const SYSTEM_GOOGLE_GROUPS = 'GOOGLE_GROUPS';
  public const SYSTEM_EMAIL = 'EMAIL';
  public const SYSTEM_SPANNER = 'SPANNER';
  public const SYSTEM_DATA_BRIDGE = 'DATA_BRIDGE';
  protected $collection_key = 'tags';
  
  public $activeTaskName;
  protected $adminsType = EnterpriseCrmEventbusProtoTaskMetadataAdmin::class;
  protected $adminsDataType = 'array';
  
  public $category;
  
  public $codeSearchLink;
  
  public $defaultJsonValidationOption;
  
  public $defaultSpec;
  
  public $description;
  
  public $descriptiveName;
  
  public $docMarkdown;
  
  public $externalCategory;
  
  public $externalCategorySequence;
  
  public $externalDocHtml;
  
  public $externalDocLink;
  
  public $externalDocMarkdown;
  
  public $g3DocLink;
  
  public $iconLink;
  
  public $isDeprecated;
  
  public $name;
  
  public $standaloneExternalDocHtml;
  
  public $status;
  
  public $system;
  
  public $tags;

  
  public function setActiveTaskName($activeTaskName)
  {
    $this->activeTaskName = $activeTaskName;
  }
  
  public function getActiveTaskName()
  {
    return $this->activeTaskName;
  }
  
  public function setAdmins($admins)
  {
    $this->admins = $admins;
  }
  
  public function getAdmins()
  {
    return $this->admins;
  }
  
  public function setCategory($category)
  {
    $this->category = $category;
  }
  
  public function getCategory()
  {
    return $this->category;
  }
  
  public function setCodeSearchLink($codeSearchLink)
  {
    $this->codeSearchLink = $codeSearchLink;
  }
  
  public function getCodeSearchLink()
  {
    return $this->codeSearchLink;
  }
  
  public function setDefaultJsonValidationOption($defaultJsonValidationOption)
  {
    $this->defaultJsonValidationOption = $defaultJsonValidationOption;
  }
  
  public function getDefaultJsonValidationOption()
  {
    return $this->defaultJsonValidationOption;
  }
  
  public function setDefaultSpec($defaultSpec)
  {
    $this->defaultSpec = $defaultSpec;
  }
  
  public function getDefaultSpec()
  {
    return $this->defaultSpec;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDescriptiveName($descriptiveName)
  {
    $this->descriptiveName = $descriptiveName;
  }
  
  public function getDescriptiveName()
  {
    return $this->descriptiveName;
  }
  
  public function setDocMarkdown($docMarkdown)
  {
    $this->docMarkdown = $docMarkdown;
  }
  
  public function getDocMarkdown()
  {
    return $this->docMarkdown;
  }
  
  public function setExternalCategory($externalCategory)
  {
    $this->externalCategory = $externalCategory;
  }
  
  public function getExternalCategory()
  {
    return $this->externalCategory;
  }
  
  public function setExternalCategorySequence($externalCategorySequence)
  {
    $this->externalCategorySequence = $externalCategorySequence;
  }
  
  public function getExternalCategorySequence()
  {
    return $this->externalCategorySequence;
  }
  
  public function setExternalDocHtml($externalDocHtml)
  {
    $this->externalDocHtml = $externalDocHtml;
  }
  
  public function getExternalDocHtml()
  {
    return $this->externalDocHtml;
  }
  
  public function setExternalDocLink($externalDocLink)
  {
    $this->externalDocLink = $externalDocLink;
  }
  
  public function getExternalDocLink()
  {
    return $this->externalDocLink;
  }
  
  public function setExternalDocMarkdown($externalDocMarkdown)
  {
    $this->externalDocMarkdown = $externalDocMarkdown;
  }
  
  public function getExternalDocMarkdown()
  {
    return $this->externalDocMarkdown;
  }
  
  public function setG3DocLink($g3DocLink)
  {
    $this->g3DocLink = $g3DocLink;
  }
  
  public function getG3DocLink()
  {
    return $this->g3DocLink;
  }
  
  public function setIconLink($iconLink)
  {
    $this->iconLink = $iconLink;
  }
  
  public function getIconLink()
  {
    return $this->iconLink;
  }
  
  public function setIsDeprecated($isDeprecated)
  {
    $this->isDeprecated = $isDeprecated;
  }
  
  public function getIsDeprecated()
  {
    return $this->isDeprecated;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setStandaloneExternalDocHtml($standaloneExternalDocHtml)
  {
    $this->standaloneExternalDocHtml = $standaloneExternalDocHtml;
  }
  
  public function getStandaloneExternalDocHtml()
  {
    return $this->standaloneExternalDocHtml;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setSystem($system)
  {
    $this->system = $system;
  }
  
  public function getSystem()
  {
    return $this->system;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(EnterpriseCrmEventbusProtoTaskMetadata::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoTaskMetadata');
