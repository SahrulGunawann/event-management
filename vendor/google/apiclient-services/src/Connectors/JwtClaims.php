<?php


namespace Google\Service\Connectors;

class JwtClaims extends \Google\Model
{
  
  public $audience;
  
  public $issuer;
  
  public $subject;

  
  public function setAudience($audience)
  {
    $this->audience = $audience;
  }
  
  public function getAudience()
  {
    return $this->audience;
  }
  
  public function setIssuer($issuer)
  {
    $this->issuer = $issuer;
  }
  
  public function getIssuer()
  {
    return $this->issuer;
  }
  
  public function setSubject($subject)
  {
    $this->subject = $subject;
  }
  
  public function getSubject()
  {
    return $this->subject;
  }
}


class_alias(JwtClaims::class, 'Google_Service_Connectors_JwtClaims');
