<?php


namespace Google\Service\MyBusinessQA\Resource;

use Google\Service\MyBusinessQA\Answer;
use Google\Service\MyBusinessQA\ListAnswersResponse;
use Google\Service\MyBusinessQA\MybusinessqandaEmpty;
use Google\Service\MyBusinessQA\UpsertAnswerRequest;


class LocationsQuestionsAnswers extends \Google\Service\Resource
{
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], MybusinessqandaEmpty::class);
  }
  
  public function listLocationsQuestionsAnswers($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAnswersResponse::class);
  }
  
  public function upsert($parent, UpsertAnswerRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('upsert', [$params], Answer::class);
  }
}


class_alias(LocationsQuestionsAnswers::class, 'Google_Service_MyBusinessQA_Resource_LocationsQuestionsAnswers');
