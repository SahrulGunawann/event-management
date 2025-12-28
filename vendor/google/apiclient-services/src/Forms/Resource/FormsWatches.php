<?php


namespace Google\Service\Forms\Resource;

use Google\Service\Forms\CreateWatchRequest;
use Google\Service\Forms\FormsEmpty;
use Google\Service\Forms\ListWatchesResponse;
use Google\Service\Forms\RenewWatchRequest;
use Google\Service\Forms\Watch;


class FormsWatches extends \Google\Service\Resource
{
  
  public function create($formId, CreateWatchRequest $postBody, $optParams = [])
  {
    $params = ['formId' => $formId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], Watch::class);
  }
  
  public function delete($formId, $watchId, $optParams = [])
  {
    $params = ['formId' => $formId, 'watchId' => $watchId];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], FormsEmpty::class);
  }
  
  public function listFormsWatches($formId, $optParams = [])
  {
    $params = ['formId' => $formId];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListWatchesResponse::class);
  }
  
  public function renew($formId, $watchId, RenewWatchRequest $postBody, $optParams = [])
  {
    $params = ['formId' => $formId, 'watchId' => $watchId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('renew', [$params], Watch::class);
  }
}


class_alias(FormsWatches::class, 'Google_Service_Forms_Resource_FormsWatches');
