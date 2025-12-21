<?php


namespace Google\Service\ContainerAnalysis;

class SecretOccurrence extends \Google\Collection
{
  
  public const KIND_SECRET_KIND_UNSPECIFIED = 'SECRET_KIND_UNSPECIFIED';
  
  public const KIND_SECRET_KIND_UNKNOWN = 'SECRET_KIND_UNKNOWN';
  
  public const KIND_SECRET_KIND_GCP_SERVICE_ACCOUNT_KEY = 'SECRET_KIND_GCP_SERVICE_ACCOUNT_KEY';
  
  public const KIND_SECRET_KIND_GCP_API_KEY = 'SECRET_KIND_GCP_API_KEY';
  
  public const KIND_SECRET_KIND_GCP_OAUTH2_CLIENT_CREDENTIALS = 'SECRET_KIND_GCP_OAUTH2_CLIENT_CREDENTIALS';
  
  public const KIND_SECRET_KIND_GCP_OAUTH2_ACCESS_TOKEN = 'SECRET_KIND_GCP_OAUTH2_ACCESS_TOKEN';
  
  public const KIND_SECRET_KIND_ANTHROPIC_ADMIN_API_KEY = 'SECRET_KIND_ANTHROPIC_ADMIN_API_KEY';
  
  public const KIND_SECRET_KIND_ANTHROPIC_API_KEY = 'SECRET_KIND_ANTHROPIC_API_KEY';
  
  public const KIND_SECRET_KIND_AZURE_ACCESS_TOKEN = 'SECRET_KIND_AZURE_ACCESS_TOKEN';
  
  public const KIND_SECRET_KIND_AZURE_IDENTITY_TOKEN = 'SECRET_KIND_AZURE_IDENTITY_TOKEN';
  
  public const KIND_SECRET_KIND_DOCKER_HUB_PERSONAL_ACCESS_TOKEN = 'SECRET_KIND_DOCKER_HUB_PERSONAL_ACCESS_TOKEN';
  
  public const KIND_SECRET_KIND_GITHUB_APP_REFRESH_TOKEN = 'SECRET_KIND_GITHUB_APP_REFRESH_TOKEN';
  
  public const KIND_SECRET_KIND_GITHUB_APP_SERVER_TO_SERVER_TOKEN = 'SECRET_KIND_GITHUB_APP_SERVER_TO_SERVER_TOKEN';
  
  public const KIND_SECRET_KIND_GITHUB_APP_USER_TO_SERVER_TOKEN = 'SECRET_KIND_GITHUB_APP_USER_TO_SERVER_TOKEN';
  
  public const KIND_SECRET_KIND_GITHUB_CLASSIC_PERSONAL_ACCESS_TOKEN = 'SECRET_KIND_GITHUB_CLASSIC_PERSONAL_ACCESS_TOKEN';
  
  public const KIND_SECRET_KIND_GITHUB_FINE_GRAINED_PERSONAL_ACCESS_TOKEN = 'SECRET_KIND_GITHUB_FINE_GRAINED_PERSONAL_ACCESS_TOKEN';
  
  public const KIND_SECRET_KIND_GITHUB_OAUTH_TOKEN = 'SECRET_KIND_GITHUB_OAUTH_TOKEN';
  
  public const KIND_SECRET_KIND_HUGGINGFACE_API_KEY = 'SECRET_KIND_HUGGINGFACE_API_KEY';
  
  public const KIND_SECRET_KIND_OPENAI_API_KEY = 'SECRET_KIND_OPENAI_API_KEY';
  
  public const KIND_SECRET_KIND_PERPLEXITY_API_KEY = 'SECRET_KIND_PERPLEXITY_API_KEY';
  
  public const KIND_SECRET_KIND_STRIPE_SECRET_KEY = 'SECRET_KIND_STRIPE_SECRET_KEY';
  
  public const KIND_SECRET_KIND_STRIPE_RESTRICTED_KEY = 'SECRET_KIND_STRIPE_RESTRICTED_KEY';
  
  public const KIND_SECRET_KIND_STRIPE_WEBHOOK_SECRET = 'SECRET_KIND_STRIPE_WEBHOOK_SECRET';
  protected $collection_key = 'statuses';
  
  public $kind;
  protected $locationsType = SecretLocation::class;
  protected $locationsDataType = 'array';
  protected $statusesType = SecretStatus::class;
  protected $statusesDataType = 'array';

  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setStatuses($statuses)
  {
    $this->statuses = $statuses;
  }
  
  public function getStatuses()
  {
    return $this->statuses;
  }
}


class_alias(SecretOccurrence::class, 'Google_Service_ContainerAnalysis_SecretOccurrence');
