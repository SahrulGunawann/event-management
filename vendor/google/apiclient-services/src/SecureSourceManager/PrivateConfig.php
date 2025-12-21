<?php


namespace Google\Service\SecureSourceManager;

class PrivateConfig extends \Google\Collection
{
  protected $collection_key = 'pscAllowedProjects';
  
  public $caPool;
  
  public $httpServiceAttachment;
  
  public $isPrivate;
  
  public $pscAllowedProjects;
  
  public $sshServiceAttachment;

  
  public function setCaPool($caPool)
  {
    $this->caPool = $caPool;
  }
  
  public function getCaPool()
  {
    return $this->caPool;
  }
  
  public function setHttpServiceAttachment($httpServiceAttachment)
  {
    $this->httpServiceAttachment = $httpServiceAttachment;
  }
  
  public function getHttpServiceAttachment()
  {
    return $this->httpServiceAttachment;
  }
  
  public function setIsPrivate($isPrivate)
  {
    $this->isPrivate = $isPrivate;
  }
  
  public function getIsPrivate()
  {
    return $this->isPrivate;
  }
  
  public function setPscAllowedProjects($pscAllowedProjects)
  {
    $this->pscAllowedProjects = $pscAllowedProjects;
  }
  
  public function getPscAllowedProjects()
  {
    return $this->pscAllowedProjects;
  }
  
  public function setSshServiceAttachment($sshServiceAttachment)
  {
    $this->sshServiceAttachment = $sshServiceAttachment;
  }
  
  public function getSshServiceAttachment()
  {
    return $this->sshServiceAttachment;
  }
}


class_alias(PrivateConfig::class, 'Google_Service_SecureSourceManager_PrivateConfig');
