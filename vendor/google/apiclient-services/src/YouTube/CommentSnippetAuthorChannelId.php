<?php


namespace Google\Service\YouTube;

class CommentSnippetAuthorChannelId extends \Google\Model
{
  
  public $value;

  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(CommentSnippetAuthorChannelId::class, 'Google_Service_YouTube_CommentSnippetAuthorChannelId');
