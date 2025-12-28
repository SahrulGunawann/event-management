<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1KeyAliasReference extends \Google\Model
{
  
  public $aliasId;
  
  public $reference;

  
  public function setAliasId($aliasId)
  {
    $this->aliasId = $aliasId;
  }
  
  public function getAliasId()
  {
    return $this->aliasId;
  }
  
  public function setReference($reference)
  {
    $this->reference = $reference;
  }
  
  public function getReference()
  {
    return $this->reference;
  }
}


class_alias(GoogleCloudApigeeV1KeyAliasReference::class, 'Google_Service_Apigee_GoogleCloudApigeeV1KeyAliasReference');
