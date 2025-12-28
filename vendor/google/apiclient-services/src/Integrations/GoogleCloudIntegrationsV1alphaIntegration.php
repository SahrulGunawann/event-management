<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaIntegration extends \Google\Model
{
  
  public $active;
  
  public $createTime;
  
  public $creatorEmail;
  
  public $description;
  
  public $lastModifierEmail;
  
  public $name;
  
  public $updateTime;

  
  public function setActive($active)
  {
    $this->active = $active;
  }
  
  public function getActive()
  {
    return $this->active;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setCreatorEmail($creatorEmail)
  {
    $this->creatorEmail = $creatorEmail;
  }
  
  public function getCreatorEmail()
  {
    return $this->creatorEmail;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLastModifierEmail($lastModifierEmail)
  {
    $this->lastModifierEmail = $lastModifierEmail;
  }
  
  public function getLastModifierEmail()
  {
    return $this->lastModifierEmail;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(GoogleCloudIntegrationsV1alphaIntegration::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaIntegration');
