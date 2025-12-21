<?php


namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1DocumentAclInfoAccessRestriction extends \Google\Collection
{
  protected $collection_key = 'principals';
  
  public $idpWide;
  protected $principalsType = GoogleCloudDiscoveryengineV1Principal::class;
  protected $principalsDataType = 'array';

  
  public function setIdpWide($idpWide)
  {
    $this->idpWide = $idpWide;
  }
  
  public function getIdpWide()
  {
    return $this->idpWide;
  }
  
  public function setPrincipals($principals)
  {
    $this->principals = $principals;
  }
  
  public function getPrincipals()
  {
    return $this->principals;
  }
}


class_alias(GoogleCloudDiscoveryengineV1DocumentAclInfoAccessRestriction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1DocumentAclInfoAccessRestriction');
