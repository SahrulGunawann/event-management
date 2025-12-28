<?php


namespace Google\Service\PeopleService;

class BatchGetContactGroupsResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = ContactGroupResponse::class;
  protected $responsesDataType = 'array';

  
  public function setResponses($responses)
  {
    $this->responses = $responses;
  }
  
  public function getResponses()
  {
    return $this->responses;
  }
}


class_alias(BatchGetContactGroupsResponse::class, 'Google_Service_PeopleService_BatchGetContactGroupsResponse');
