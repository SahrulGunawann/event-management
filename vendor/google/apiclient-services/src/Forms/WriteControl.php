<?php


namespace Google\Service\Forms;

class WriteControl extends \Google\Model
{
  
  public $requiredRevisionId;
  
  public $targetRevisionId;

  
  public function setRequiredRevisionId($requiredRevisionId)
  {
    $this->requiredRevisionId = $requiredRevisionId;
  }
  
  public function getRequiredRevisionId()
  {
    return $this->requiredRevisionId;
  }
  
  public function setTargetRevisionId($targetRevisionId)
  {
    $this->targetRevisionId = $targetRevisionId;
  }
  
  public function getTargetRevisionId()
  {
    return $this->targetRevisionId;
  }
}


class_alias(WriteControl::class, 'Google_Service_Forms_WriteControl');
