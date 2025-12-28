<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2ArticleAnswer extends \Google\Collection
{
  protected $collection_key = 'snippets';
  
  public $answerRecord;
  
  public $confidence;
  
  public $metadata;
  
  public $snippets;
  
  public $title;
  
  public $uri;

  
  public function setAnswerRecord($answerRecord)
  {
    $this->answerRecord = $answerRecord;
  }
  
  public function getAnswerRecord()
  {
    return $this->answerRecord;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setMetadata($metadata)
  {
    $this->metadata = $metadata;
  }
  
  public function getMetadata()
  {
    return $this->metadata;
  }
  
  public function setSnippets($snippets)
  {
    $this->snippets = $snippets;
  }
  
  public function getSnippets()
  {
    return $this->snippets;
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


class_alias(GoogleCloudDialogflowV2ArticleAnswer::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2ArticleAnswer');
