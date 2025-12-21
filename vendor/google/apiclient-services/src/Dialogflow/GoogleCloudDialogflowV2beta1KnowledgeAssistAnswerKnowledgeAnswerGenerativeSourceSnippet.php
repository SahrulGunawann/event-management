<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1KnowledgeAssistAnswerKnowledgeAnswerGenerativeSourceSnippet extends \Google\Model
{
  
  public $metadata;
  
  public $text;
  
  public $title;
  
  public $uri;

  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(GoogleCloudDialogflowV2beta1KnowledgeAssistAnswerKnowledgeAnswerGenerativeSourceSnippet::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1KnowledgeAssistAnswerKnowledgeAnswerGenerativeSourceSnippet');
