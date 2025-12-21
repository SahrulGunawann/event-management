<?php


namespace Google\Service\Forms\Resource;

use Google\Service\Forms\FormResponse;
use Google\Service\Forms\ListFormResponsesResponse;


class FormsResponses extends \Google\Service\Resource
{
  
  public function get($formId, $responseId, $optParams = [])
  {
    $params = ['formId' => $formId, 'responseId' => $responseId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], FormResponse::class);
  }
  
  public function listFormsResponses($formId, $optParams = [])
  {
    $params = ['formId' => $formId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListFormResponsesResponse::class);
  }
}


class_alias(FormsResponses::class, 'Google_Service_Forms_Resource_FormsResponses');
