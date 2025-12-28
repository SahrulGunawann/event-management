<?php


namespace Google\Service\ContainerAnalysis;

class License extends \Google\Model
{
  
  public $comments;
  
  public $expression;

  
  public function setComments($comments)
  {
    $this->comments = $comments;
  }
  
  public function getComments()
  {
    return $this->comments;
  }
  
  public function setExpression($expression)
  {
    $this->expression = $expression;
  }
  
  public function getExpression()
  {
    return $this->expression;
  }
}


class_alias(License::class, 'Google_Service_ContainerAnalysis_License');
