<?php


namespace Google\Service\Drive\Resource;

use Google\Service\Drive\ChangeList;
use Google\Service\Drive\Channel;
use Google\Service\Drive\StartPageToken;


class Changes extends \Google\Service\Resource
{
  
  public function getStartPageToken($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('getStartPageToken', [$params], StartPageToken::class);
  }
  
  public function listChanges($pageToken, $optParams = [])
  {
    $params = ['pageToken' => $pageToken];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ChangeList::class);
  }
  
  public function watch($pageToken, Channel $postBody, $optParams = [])
  {
    $params = ['pageToken' => $pageToken, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('watch', [$params], Channel::class);
  }
}


class_alias(Changes::class, 'Google_Service_Drive_Resource_Changes');
