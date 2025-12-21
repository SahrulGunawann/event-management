<?php


namespace Google\Service\TagManager;

class ContainerVersion extends \Google\Collection
{
  protected $collection_key = 'zone';
  
  public $accountId;
  protected $builtInVariableType = BuiltInVariable::class;
  protected $builtInVariableDataType = 'array';
  protected $clientType = Client::class;
  protected $clientDataType = 'array';
  protected $containerType = Container::class;
  protected $containerDataType = '';
  
  public $containerId;
  
  public $containerVersionId;
  protected $customTemplateType = CustomTemplate::class;
  protected $customTemplateDataType = 'array';
  
  public $deleted;
  
  public $description;
  
  public $fingerprint;
  protected $folderType = Folder::class;
  protected $folderDataType = 'array';
  protected $gtagConfigType = GtagConfig::class;
  protected $gtagConfigDataType = 'array';
  
  public $name;
  
  public $path;
  protected $tagType = Tag::class;
  protected $tagDataType = 'array';
  
  public $tagManagerUrl;
  protected $transformationType = Transformation::class;
  protected $transformationDataType = 'array';
  protected $triggerType = Trigger::class;
  protected $triggerDataType = 'array';
  protected $variableType = Variable::class;
  protected $variableDataType = 'array';
  protected $zoneType = Zone::class;
  protected $zoneDataType = 'array';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setBuiltInVariable($builtInVariable)
  {
    $this->builtInVariable = $builtInVariable;
  }
  
  public function getBuiltInVariable()
  {
    return $this->builtInVariable;
  }
  
  public function setClient($client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setContainer(Container $container)
  {
    $this->container = $container;
  }
  
  public function getContainer()
  {
    return $this->container;
  }
  
  public function setContainerId($containerId)
  {
    $this->containerId = $containerId;
  }
  
  public function getContainerId()
  {
    return $this->containerId;
  }
  
  public function setContainerVersionId($containerVersionId)
  {
    $this->containerVersionId = $containerVersionId;
  }
  
  public function getContainerVersionId()
  {
    return $this->containerVersionId;
  }
  
  public function setCustomTemplate($customTemplate)
  {
    $this->customTemplate = $customTemplate;
  }
  
  public function getCustomTemplate()
  {
    return $this->customTemplate;
  }
  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setFingerprint($fingerprint)
  {
    $this->fingerprint = $fingerprint;
  }
  
  public function getFingerprint()
  {
    return $this->fingerprint;
  }
  
  public function setFolder($folder)
  {
    $this->folder = $folder;
  }
  
  public function getFolder()
  {
    return $this->folder;
  }
  
  public function setGtagConfig($gtagConfig)
  {
    $this->gtagConfig = $gtagConfig;
  }
  
  public function getGtagConfig()
  {
    return $this->gtagConfig;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPath($path)
  {
    $this->path = $path;
  }
  
  public function getPath()
  {
    return $this->path;
  }
  
  public function setTag($tag)
  {
    $this->tag = $tag;
  }
  
  public function getTag()
  {
    return $this->tag;
  }
  
  public function setTagManagerUrl($tagManagerUrl)
  {
    $this->tagManagerUrl = $tagManagerUrl;
  }
  
  public function getTagManagerUrl()
  {
    return $this->tagManagerUrl;
  }
  
  public function setTransformation($transformation)
  {
    $this->transformation = $transformation;
  }
  
  public function getTransformation()
  {
    return $this->transformation;
  }
  
  public function setTrigger($trigger)
  {
    $this->trigger = $trigger;
  }
  
  public function getTrigger()
  {
    return $this->trigger;
  }
  
  public function setVariable($variable)
  {
    $this->variable = $variable;
  }
  
  public function getVariable()
  {
    return $this->variable;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(ContainerVersion::class, 'Google_Service_TagManager_ContainerVersion');
