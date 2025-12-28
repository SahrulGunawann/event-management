<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1CommonNameConfig extends \Google\Model
{
  
  public $matchWildCards;
  
  public $name;

  
  public function setMatchWildCards($matchWildCards)
  {
    $this->matchWildCards = $matchWildCards;
  }
  
  public function getMatchWildCards()
  {
    return $this->matchWildCards;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(GoogleCloudApigeeV1CommonNameConfig::class, 'Google_Service_Apigee_GoogleCloudApigeeV1CommonNameConfig');
