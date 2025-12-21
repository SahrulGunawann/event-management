<?php


namespace Google\Service\PeopleService;

class GetPeopleResponse extends \Google\Collection
{
  protected $collection_key = 'responses';
  protected $responsesType = PersonResponse::class;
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


class_alias(GetPeopleResponse::class, 'Google_Service_PeopleService_GetPeopleResponse');
