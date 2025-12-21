<?php


namespace Google\Service\Slides;

class WriteControl extends \Google\Model
{
  
  public $requiredRevisionId;

  
  public function setRequiredRevisionId($requiredRevisionId)
  {
    $this->requiredRevisionId = $requiredRevisionId;
  }
  
  public function getRequiredRevisionId()
  {
    return $this->requiredRevisionId;
  }
}


class_alias(WriteControl::class, 'Google_Service_Slides_WriteControl');
