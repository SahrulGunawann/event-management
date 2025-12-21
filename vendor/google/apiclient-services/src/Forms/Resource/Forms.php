<?php


namespace Google\Service\Forms\Resource;

use Google\Service\Forms\BatchUpdateFormRequest;
use Google\Service\Forms\BatchUpdateFormResponse;
use Google\Service\Forms\Form;
use Google\Service\Forms\SetPublishSettingsRequest;
use Google\Service\Forms\SetPublishSettingsResponse;


class Forms extends \Google\Service\Resource
{
  
  public function batchUpdate($formId, BatchUpdateFormRequest $postBody, $optParams = [])
  {
    $params = ['formId' => $formId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('batchUpdate', [$params], BatchUpdateFormResponse::class);
  }
  
  public function create(Form $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Form::class);
  }
  
  public function get($formId, $optParams = [])
  {
    $params = ['formId' => $formId];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], Form::class);
  }
  
  public function setPublishSettings($formId, SetPublishSettingsRequest $postBody, $optParams = [])
  {
    $params = ['formId' => $formId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('setPublishSettings', [$params], SetPublishSettingsResponse::class);
  }
}


class_alias(Forms::class, 'Google_Service_Forms_Resource_Forms');
