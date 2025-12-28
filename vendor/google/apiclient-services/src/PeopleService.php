<?php


namespace Google\Service;

use Google\Client;


class PeopleService extends \Google\Service
{
  
  const CONTACTS =
      "https://www.googleapis.com/auth/contacts";
  
  const CONTACTS_OTHER_READONLY =
      "https://www.googleapis.com/auth/contacts.other.readonly";
  
  const CONTACTS_READONLY =
      "https://www.googleapis.com/auth/contacts.readonly";
  
  const DIRECTORY_READONLY =
      "https://www.googleapis.com/auth/directory.readonly";
  
  const USER_ADDRESSES_READ =
      "https://www.googleapis.com/auth/user.addresses.read";
  
  const USER_BIRTHDAY_READ =
      "https://www.googleapis.com/auth/user.birthday.read";
  
  const USER_EMAILS_READ =
      "https://www.googleapis.com/auth/user.emails.read";
  
  const USER_GENDER_READ =
      "https://www.googleapis.com/auth/user.gender.read";
  
  const USER_ORGANIZATION_READ =
      "https://www.googleapis.com/auth/user.organization.read";
  
  const USER_PHONENUMBERS_READ =
      "https://www.googleapis.com/auth/user.phonenumbers.read";
  
  const USERINFO_EMAIL =
      "https://www.googleapis.com/auth/userinfo.email";
  
  const USERINFO_PROFILE =
      "https://www.googleapis.com/auth/userinfo.profile";

  public $contactGroups;
  public $contactGroups_members;
  public $otherContacts;
  public $people;
  public $people_connections;
  public $rootUrlTemplate;

  
  public function __construct($clientOrConfig = [], $rootUrl = null)
  {
    parent::__construct($clientOrConfig);
    $this->rootUrl = $rootUrl ?: 'https://people.googleapis.com/';
    $this->rootUrlTemplate = $rootUrl ?: 'https://people.UNIVERSE_DOMAIN/';
    $this->servicePath = '';
    $this->batchPath = 'batch';
    $this->version = 'v1';
    $this->serviceName = 'people';

    $this->contactGroups = new PeopleService\Resource\ContactGroups(
        $this,
        $this->serviceName,
        'contactGroups',
        [
          'methods' => [
            'batchGet' => [
              'path' => 'v1/contactGroups:batchGet',
              'httpMethod' => 'GET',
              'parameters' => [
                'groupFields' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'maxMembers' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'resourceNames' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],'create' => [
              'path' => 'v1/contactGroups',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'delete' => [
              'path' => 'v1/{+resourceName}',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'resourceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'deleteContacts' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
              ],
            ],'get' => [
              'path' => 'v1/{+resourceName}',
              'httpMethod' => 'GET',
              'parameters' => [
                'resourceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'groupFields' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'maxMembers' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
              ],
            ],'list' => [
              'path' => 'v1/contactGroups',
              'httpMethod' => 'GET',
              'parameters' => [
                'groupFields' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'syncToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'update' => [
              'path' => 'v1/{+resourceName}',
              'httpMethod' => 'PUT',
              'parameters' => [
                'resourceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->contactGroups_members = new PeopleService\Resource\ContactGroupsMembers(
        $this,
        $this->serviceName,
        'members',
        [
          'methods' => [
            'modify' => [
              'path' => 'v1/{+resourceName}/members:modify',
              'httpMethod' => 'POST',
              'parameters' => [
                'resourceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->otherContacts = new PeopleService\Resource\OtherContacts(
        $this,
        $this->serviceName,
        'otherContacts',
        [
          'methods' => [
            'copyOtherContactToMyContactsGroup' => [
              'path' => 'v1/{+resourceName}:copyOtherContactToMyContactsGroup',
              'httpMethod' => 'POST',
              'parameters' => [
                'resourceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'list' => [
              'path' => 'v1/otherContacts',
              'httpMethod' => 'GET',
              'parameters' => [
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'readMask' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'requestSyncToken' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'sources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'syncToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'search' => [
              'path' => 'v1/otherContacts:search',
              'httpMethod' => 'GET',
              'parameters' => [
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'query' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'readMask' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
    $this->people = new PeopleService\Resource\People(
        $this,
        $this->serviceName,
        'people',
        [
          'methods' => [
            'batchCreateContacts' => [
              'path' => 'v1/people:batchCreateContacts',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'batchDeleteContacts' => [
              'path' => 'v1/people:batchDeleteContacts',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'batchUpdateContacts' => [
              'path' => 'v1/people:batchUpdateContacts',
              'httpMethod' => 'POST',
              'parameters' => [],
            ],'createContact' => [
              'path' => 'v1/people:createContact',
              'httpMethod' => 'POST',
              'parameters' => [
                'personFields' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'sources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],'deleteContact' => [
              'path' => 'v1/{+resourceName}:deleteContact',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'resourceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],'deleteContactPhoto' => [
              'path' => 'v1/{+resourceName}:deleteContactPhoto',
              'httpMethod' => 'DELETE',
              'parameters' => [
                'resourceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'personFields' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'sources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],'get' => [
              'path' => 'v1/{+resourceName}',
              'httpMethod' => 'GET',
              'parameters' => [
                'resourceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'personFields' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'requestMask.includeField' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'sources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],'getBatchGet' => [
              'path' => 'v1/people:batchGet',
              'httpMethod' => 'GET',
              'parameters' => [
                'personFields' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'requestMask.includeField' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'resourceNames' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'sources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],'listDirectoryPeople' => [
              'path' => 'v1/people:listDirectoryPeople',
              'httpMethod' => 'GET',
              'parameters' => [
                'mergeSources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'readMask' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'requestSyncToken' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'sources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'syncToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'searchContacts' => [
              'path' => 'v1/people:searchContacts',
              'httpMethod' => 'GET',
              'parameters' => [
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'query' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'readMask' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'sources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],'searchDirectoryPeople' => [
              'path' => 'v1/people:searchDirectoryPeople',
              'httpMethod' => 'GET',
              'parameters' => [
                'mergeSources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'query' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'readMask' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'sources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
              ],
            ],'updateContact' => [
              'path' => 'v1/{+resourceName}:updateContact',
              'httpMethod' => 'PATCH',
              'parameters' => [
                'resourceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'personFields' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'sources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'updatePersonFields' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],'updateContactPhoto' => [
              'path' => 'v1/{+resourceName}:updateContactPhoto',
              'httpMethod' => 'PATCH',
              'parameters' => [
                'resourceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
              ],
            ],
          ]
        ]
    );
    $this->people_connections = new PeopleService\Resource\PeopleConnections(
        $this,
        $this->serviceName,
        'connections',
        [
          'methods' => [
            'list' => [
              'path' => 'v1/{+resourceName}/connections',
              'httpMethod' => 'GET',
              'parameters' => [
                'resourceName' => [
                  'location' => 'path',
                  'type' => 'string',
                  'required' => true,
                ],
                'pageSize' => [
                  'location' => 'query',
                  'type' => 'integer',
                ],
                'pageToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'personFields' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'requestMask.includeField' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'requestSyncToken' => [
                  'location' => 'query',
                  'type' => 'boolean',
                ],
                'sortOrder' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
                'sources' => [
                  'location' => 'query',
                  'type' => 'string',
                  'repeated' => true,
                ],
                'syncToken' => [
                  'location' => 'query',
                  'type' => 'string',
                ],
              ],
            ],
          ]
        ]
    );
  }
}


class_alias(PeopleService::class, 'Google_Service_PeopleService');
