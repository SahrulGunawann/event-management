<?php


namespace Google\Service\YouTube\Resource;

use Google\Service\YouTube\ChannelSection;
use Google\Service\YouTube\ChannelSectionListResponse;


class ChannelSections extends \Google\Service\Resource
{
  
  public function delete($id, $optParams = [])
  {
    $params = ['id' => $id];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params]);
  }
  
  public function insert($part, ChannelSection $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('insert', [$params], ChannelSection::class);
  }
  
  public function listChannelSections($part, $optParams = [])
  {
    $params = ['part' => $part];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ChannelSectionListResponse::class);
  }
  
  public function update($part, ChannelSection $postBody, $optParams = [])
  {
    $params = ['part' => $part, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('update', [$params], ChannelSection::class);
  }
}


class_alias(ChannelSections::class, 'Google_Service_YouTube_Resource_ChannelSections');
