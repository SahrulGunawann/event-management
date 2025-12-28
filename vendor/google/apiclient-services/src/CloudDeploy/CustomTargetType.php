<?php


namespace Google\Service\CloudDeploy;

class CustomTargetType extends \Google\Model
{
  
  public $annotations;
  
  public $createTime;
  protected $customActionsType = CustomTargetSkaffoldActions::class;
  protected $customActionsDataType = '';
  
  public $customTargetTypeId;
  
  public $description;
  
  public $etag;
  
  public $labels;
  
  public $name;
  
  public $uid;
  
  public $updateTime;

  
  public function setAnnotations($annotations)
  {
    $this->annotations = $annotations;
  }
  
  public function getAnnotations()
  {
    return $this->annotations;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCustomActions(CustomTargetSkaffoldActions $customActions)
  {
    $this->customActions = $customActions;
  }
  
  public function getCustomActions()
  {
    return $this->customActions;
  }
  
  public function setCustomTargetTypeId($customTargetTypeId)
  {
    $this->customTargetTypeId = $customTargetTypeId;
  }
  
  public function getCustomTargetTypeId()
  {
    return $this->customTargetTypeId;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEtag($etag)
  {
    $this->etag = $etag;
  }
  
  public function getEtag()
  {
    return $this->etag;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setUid($uid)
  {
    $this->uid = $uid;
  }
  
  public function getUid()
  {
    return $this->uid;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(CustomTargetType::class, 'Google_Service_CloudDeploy_CustomTargetType');
