<?php


namespace Google\Service\WorkspaceEvents;

class AgentCard extends \Google\Collection
{
  protected $collection_key = 'skills';
  protected $additionalInterfacesType = AgentInterface::class;
  protected $additionalInterfacesDataType = 'array';
  protected $capabilitiesType = AgentCapabilities::class;
  protected $capabilitiesDataType = '';
  
  public $defaultInputModes;
  
  public $defaultOutputModes;
  
  public $description;
  
  public $documentationUrl;
  
  public $iconUrl;
  
  public $name;
  
  public $preferredTransport;
  
  public $protocolVersion;
  protected $providerType = AgentProvider::class;
  protected $providerDataType = '';
  protected $securityType = Security::class;
  protected $securityDataType = 'array';
  protected $securitySchemesType = SecurityScheme::class;
  protected $securitySchemesDataType = 'map';
  protected $signaturesType = AgentCardSignature::class;
  protected $signaturesDataType = 'array';
  protected $skillsType = AgentSkill::class;
  protected $skillsDataType = 'array';
  
  public $supportsAuthenticatedExtendedCard;
  
  public $url;
  
  public $version;

  
  public function setAdditionalInterfaces($additionalInterfaces)
  {
    $this->additionalInterfaces = $additionalInterfaces;
  }
  
  public function getAdditionalInterfaces()
  {
    return $this->additionalInterfaces;
  }
  
  public function setCapabilities(AgentCapabilities $capabilities)
  {
    $this->capabilities = $capabilities;
  }
  
  public function getCapabilities()
  {
    return $this->capabilities;
  }
  
  public function setDefaultInputModes($defaultInputModes)
  {
    $this->defaultInputModes = $defaultInputModes;
  }
  
  public function getDefaultInputModes()
  {
    return $this->defaultInputModes;
  }
  
  public function setDefaultOutputModes($defaultOutputModes)
  {
    $this->defaultOutputModes = $defaultOutputModes;
  }
  
  public function getDefaultOutputModes()
  {
    return $this->defaultOutputModes;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDocumentationUrl($documentationUrl)
  {
    $this->documentationUrl = $documentationUrl;
  }
  
  public function getDocumentationUrl()
  {
    return $this->documentationUrl;
  }
  
  public function setIconUrl($iconUrl)
  {
    $this->iconUrl = $iconUrl;
  }
  
  public function getIconUrl()
  {
    return $this->iconUrl;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPreferredTransport($preferredTransport)
  {
    $this->preferredTransport = $preferredTransport;
  }
  
  public function getPreferredTransport()
  {
    return $this->preferredTransport;
  }
  
  public function setProtocolVersion($protocolVersion)
  {
    $this->protocolVersion = $protocolVersion;
  }
  
  public function getProtocolVersion()
  {
    return $this->protocolVersion;
  }
  
  public function setProvider(AgentProvider $provider)
  {
    $this->provider = $provider;
  }
  
  public function getProvider()
  {
    return $this->provider;
  }
  
  public function setSecurity($security)
  {
    $this->security = $security;
  }
  
  public function getSecurity()
  {
    return $this->security;
  }
  
  public function setSecuritySchemes($securitySchemes)
  {
    $this->securitySchemes = $securitySchemes;
  }
  
  public function getSecuritySchemes()
  {
    return $this->securitySchemes;
  }
  
  public function setSignatures($signatures)
  {
    $this->signatures = $signatures;
  }
  
  public function getSignatures()
  {
    return $this->signatures;
  }
  
  public function setSkills($skills)
  {
    $this->skills = $skills;
  }
  
  public function getSkills()
  {
    return $this->skills;
  }
  
  public function setSupportsAuthenticatedExtendedCard($supportsAuthenticatedExtendedCard)
  {
    $this->supportsAuthenticatedExtendedCard = $supportsAuthenticatedExtendedCard;
  }
  
  public function getSupportsAuthenticatedExtendedCard()
  {
    return $this->supportsAuthenticatedExtendedCard;
  }
  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
}


class_alias(AgentCard::class, 'Google_Service_WorkspaceEvents_AgentCard');
