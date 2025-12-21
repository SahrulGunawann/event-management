<?php


namespace Google\Service\AndroidPublisher\Resource;

use Google\Service\AndroidPublisher\AddTargetingRequest;
use Google\Service\AndroidPublisher\AddTargetingResponse;
use Google\Service\AndroidPublisher\AppRecoveryAction;
use Google\Service\AndroidPublisher\CancelAppRecoveryRequest;
use Google\Service\AndroidPublisher\CancelAppRecoveryResponse;
use Google\Service\AndroidPublisher\CreateDraftAppRecoveryRequest;
use Google\Service\AndroidPublisher\DeployAppRecoveryRequest;
use Google\Service\AndroidPublisher\DeployAppRecoveryResponse;
use Google\Service\AndroidPublisher\ListAppRecoveriesResponse;


class Apprecovery extends \Google\Service\Resource
{
  
  public function addTargeting($packageName, $appRecoveryId, AddTargetingRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'appRecoveryId' => $appRecoveryId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('addTargeting', [$params], AddTargetingResponse::class);
  }
  
  public function cancel($packageName, $appRecoveryId, CancelAppRecoveryRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'appRecoveryId' => $appRecoveryId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], CancelAppRecoveryResponse::class);
  }
  
  public function create($packageName, CreateDraftAppRecoveryRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], AppRecoveryAction::class);
  }
  
  public function deploy($packageName, $appRecoveryId, DeployAppRecoveryRequest $postBody, $optParams = [])
  {
    $params = ['packageName' => $packageName, 'appRecoveryId' => $appRecoveryId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('deploy', [$params], DeployAppRecoveryResponse::class);
  }
  
  public function listApprecovery($packageName, $optParams = [])
  {
    $params = ['packageName' => $packageName];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListAppRecoveriesResponse::class);
  }
}


class_alias(Apprecovery::class, 'Google_Service_AndroidPublisher_Resource_Apprecovery');
