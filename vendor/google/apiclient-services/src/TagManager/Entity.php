<?php


namespace Google\Service\TagManager;

class Entity extends \Google\Model
{
  public const CHANGE_STATUS_changeStatusUnspecified = 'changeStatusUnspecified';
  
  public const CHANGE_STATUS_none = 'none';
  
  public const CHANGE_STATUS_added = 'added';
  
  public const CHANGE_STATUS_deleted = 'deleted';
  
  public const CHANGE_STATUS_updated = 'updated';
  protected $builtInVariableType = BuiltInVariable::class;
  protected $builtInVariableDataType = '';
  
  public $changeStatus;
  protected $clientType = Client::class;
  protected $clientDataType = '';
  protected $customTemplateType = CustomTemplate::class;
  protected $customTemplateDataType = '';
  protected $folderType = Folder::class;
  protected $folderDataType = '';
  protected $gtagConfigType = GtagConfig::class;
  protected $gtagConfigDataType = '';
  protected $tagType = Tag::class;
  protected $tagDataType = '';
  protected $transformationType = Transformation::class;
  protected $transformationDataType = '';
  protected $triggerType = Trigger::class;
  protected $triggerDataType = '';
  protected $variableType = Variable::class;
  protected $variableDataType = '';
  protected $zoneType = Zone::class;
  protected $zoneDataType = '';

  
  public function setBuiltInVariable(BuiltInVariable $builtInVariable)
  {
    $this->builtInVariable = $builtInVariable;
  }
  
  public function getBuiltInVariable()
  {
    return $this->builtInVariable;
  }
  
  public function setChangeStatus($changeStatus)
  {
    $this->changeStatus = $changeStatus;
  }
  
  public function getChangeStatus()
  {
    return $this->changeStatus;
  }
  
  public function setClient(Client $client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setCustomTemplate(CustomTemplate $customTemplate)
  {
    $this->customTemplate = $customTemplate;
  }
  
  public function getCustomTemplate()
  {
    return $this->customTemplate;
  }
  
  public function setFolder(Folder $folder)
  {
    $this->folder = $folder;
  }
  
  public function getFolder()
  {
    return $this->folder;
  }
  
  public function setGtagConfig(GtagConfig $gtagConfig)
  {
    $this->gtagConfig = $gtagConfig;
  }
  
  public function getGtagConfig()
  {
    return $this->gtagConfig;
  }
  
  public function setTag(Tag $tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
  
  public function setTransformation(Transformation $transformation)
  {
    $this->transformation = $transformation;
  }
  
  public function getTransformation()
  {
    return $this->transformation;
  }
  
  public function setTrigger(Trigger $trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
  
  public function setVariable(Variable $variable)
  {
    $this->variable = $variable;
  }
  
  public function getVariable()
  {
    return $this->variable;
  }
  
  public function setZone(Zone $zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(Entity::class, 'Google_Service_TagManager_Entity');
