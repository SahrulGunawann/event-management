<?php


namespace Google\Service\Translate;

class ListExamplesResponse extends \Google\Collection
{
  protected $collection_key = 'examples';
  protected $examplesType = Example::class;
  protected $examplesDataType = 'array';
  
  public $nextPageToken;

  
  public function setExamples($examples)
  {
    $this->examples = $examples;
  }
  
  public function getExamples()
  {
    return $this->examples;
  }
  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
}


class_alias(ListExamplesResponse::class, 'Google_Service_Translate_ListExamplesResponse');
