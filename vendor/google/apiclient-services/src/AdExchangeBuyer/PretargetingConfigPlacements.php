<?php


namespace Google\Service\AdExchangeBuyer;

class PretargetingConfigPlacements extends \Google\Model
{
  public $token;
  public $type;

  public function setToken($token)
  {
    $this->token = $token;
  }
  public function getToken()
  {
    return $this->token;
  }
  public function setType($type)
  {
    $this->type = $type;
  }
  public function getType()
  {
    return $this->type;
  }
}


class_alias(PretargetingConfigPlacements::class, 'Google_Service_AdExchangeBuyer_PretargetingConfigPlacements');
