<?php


namespace Google\Service\CloudSearch;

class SocialGraphNodeProto extends \Google\Model
{
  
  public $sgnDomain;
  
  public $sgnPk;

  
  public function setSgnDomain($sgnDomain)
  {
    $this->sgnDomain = $sgnDomain;
  }
  
  public function getSgnDomain()
  {
    return $this->sgnDomain;
  }
  
  public function setSgnPk($sgnPk)
  {
    $this->sgnPk = $sgnPk;
  }
  
  public function getSgnPk()
  {
    return $this->sgnPk;
  }
}


class_alias(SocialGraphNodeProto::class, 'Google_Service_CloudSearch_SocialGraphNodeProto');
