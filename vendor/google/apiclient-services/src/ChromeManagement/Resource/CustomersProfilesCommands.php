<?php


namespace Google\Service\ChromeManagement\Resource;

use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1ChromeBrowserProfileCommand;
use Google\Service\ChromeManagement\GoogleChromeManagementVersionsV1ListChromeBrowserProfileCommandsResponse;


class CustomersProfilesCommands extends \Google\Service\Resource
{
  
  public function create($parent, GoogleChromeManagementVersionsV1ChromeBrowserProfileCommand $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('create', [$params], GoogleChromeManagementVersionsV1ChromeBrowserProfileCommand::class);
  }
  
  public function get($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('get', [$params], GoogleChromeManagementVersionsV1ChromeBrowserProfileCommand::class);
  }
  
  public function listCustomersProfilesCommands($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], GoogleChromeManagementVersionsV1ListChromeBrowserProfileCommandsResponse::class);
  }
}


class_alias(CustomersProfilesCommands::class, 'Google_Service_ChromeManagement_Resource_CustomersProfilesCommands');
