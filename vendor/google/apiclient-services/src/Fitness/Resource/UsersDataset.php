<?php


namespace Google\Service\Fitness\Resource;

use Google\Service\Fitness\AggregateRequest;
use Google\Service\Fitness\AggregateResponse;


class UsersDataset extends \Google\Service\Resource
{
  
  public function aggregate($userId, AggregateRequest $postBody, $optParams = [])
  {
    $params = ['userId' => $userId, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('aggregate', [$params], AggregateResponse::class);
  }
}


class_alias(UsersDataset::class, 'Google_Service_Fitness_Resource_UsersDataset');
