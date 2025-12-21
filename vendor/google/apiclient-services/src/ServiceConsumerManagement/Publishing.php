<?php


namespace Google\Service\ServiceConsumerManagement;

class Publishing extends \Google\Collection
{
  
  public const ORGANIZATION_CLIENT_LIBRARY_ORGANIZATION_UNSPECIFIED = 'CLIENT_LIBRARY_ORGANIZATION_UNSPECIFIED';
  
  public const ORGANIZATION_CLOUD = 'CLOUD';
  
  public const ORGANIZATION_ADS = 'ADS';
  
  public const ORGANIZATION_PHOTOS = 'PHOTOS';
  
  public const ORGANIZATION_STREET_VIEW = 'STREET_VIEW';
  
  public const ORGANIZATION_SHOPPING = 'SHOPPING';
  
  public const ORGANIZATION_GEO = 'GEO';
  
  public const ORGANIZATION_GENERATIVE_AI = 'GENERATIVE_AI';
  protected $collection_key = 'methodSettings';
  
  public $apiShortName;
  
  public $codeownerGithubTeams;
  
  public $docTagPrefix;
  
  public $documentationUri;
  
  public $githubLabel;
  protected $librarySettingsType = ClientLibrarySettings::class;
  protected $librarySettingsDataType = 'array';
  protected $methodSettingsType = MethodSettings::class;
  protected $methodSettingsDataType = 'array';
  
  public $newIssueUri;
  
  public $organization;
  
  public $protoReferenceDocumentationUri;
  
  public $restReferenceDocumentationUri;

  
  public function setApiShortName($apiShortName)
  {
    $this->apiShortName = $apiShortName;
  }
  
  public function getApiShortName()
  {
    return $this->apiShortName;
  }
  
  public function setCodeownerGithubTeams($codeownerGithubTeams)
  {
    $this->codeownerGithubTeams = $codeownerGithubTeams;
  }
  
  public function getCodeownerGithubTeams()
  {
    return $this->codeownerGithubTeams;
  }
  
  public function setDocTagPrefix($docTagPrefix)
  {
    $this->docTagPrefix = $docTagPrefix;
  }
  
  public function getDocTagPrefix()
  {
    return $this->docTagPrefix;
  }
  
  public function setDocumentationUri($documentationUri)
  {
    $this->documentationUri = $documentationUri;
  }
  
  public function getDocumentationUri()
  {
    return $this->documentationUri;
  }
  
  public function setGithubLabel($githubLabel)
  {
    $this->githubLabel = $githubLabel;
  }
  
  public function getGithubLabel()
  {
    return $this->githubLabel;
  }
  
  public function setLibrarySettings($librarySettings)
  {
    $this->librarySettings = $librarySettings;
  }
  
  public function getLibrarySettings()
  {
    return $this->librarySettings;
  }
  
  public function setMethodSettings($methodSettings)
  {
    $this->methodSettings = $methodSettings;
  }
  
  public function getMethodSettings()
  {
    return $this->methodSettings;
  }
  
  public function setNewIssueUri($newIssueUri)
  {
    $this->newIssueUri = $newIssueUri;
  }
  
  public function getNewIssueUri()
  {
    return $this->newIssueUri;
  }
  
  public function setOrganization($organization)
  {
    $this->organization = $organization;
  }
  
  public function getOrganization()
  {
    return $this->organization;
  }
  
  public function setProtoReferenceDocumentationUri($protoReferenceDocumentationUri)
  {
    $this->protoReferenceDocumentationUri = $protoReferenceDocumentationUri;
  }
  
  public function getProtoReferenceDocumentationUri()
  {
    return $this->protoReferenceDocumentationUri;
  }
  
  public function setRestReferenceDocumentationUri($restReferenceDocumentationUri)
  {
    $this->restReferenceDocumentationUri = $restReferenceDocumentationUri;
  }
  
  public function getRestReferenceDocumentationUri()
  {
    return $this->restReferenceDocumentationUri;
  }
}


class_alias(Publishing::class, 'Google_Service_ServiceConsumerManagement_Publishing');
