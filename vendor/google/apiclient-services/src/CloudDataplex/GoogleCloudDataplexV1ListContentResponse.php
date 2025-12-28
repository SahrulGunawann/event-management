<?php


namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1ListContentResponse extends \Google\Collection
{
  protected $collection_key = 'content';
  protected $contentType = GoogleCloudDataplexV1Content::class;
  protected $contentDataType = 'array';
  
  public $nextPageToken;

  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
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


class_alias(GoogleCloudDataplexV1ListContentResponse::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1ListContentResponse');
