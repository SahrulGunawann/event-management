<?php


namespace Google\Service\Forms;

class ListFormResponsesResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  
  public $nextPageToken;
  protected $responsesType = FormResponse::class;
  protected $responsesDataType = 'array';

  
  public function setNextPageToken($nextPageToken)
  {
    $this->nextPageToken = $nextPageToken;
  }
  
  public function getNextPageToken()
  {
    return $this->nextPageToken;
  }
  
  public function setResponses($responses)
  {
    $this->responses = $responses;
  }
  
  public function getResponses()
  {
    return $this->responses;
  }
}


class_alias(ListFormResponsesResponse::class, 'Google_Service_Forms_ListFormResponsesResponse');
