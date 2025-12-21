<?php


namespace Google\Service\CloudBuild;

class BuildTrigger extends \Google\Collection
{
  protected $collection_key = 'tags';
  protected $approvalConfigType = ApprovalConfig::class;
  protected $approvalConfigDataType = '';
  
  public $autodetect;
  protected $bitbucketServerTriggerConfigType = BitbucketServerTriggerConfig::class;
  protected $bitbucketServerTriggerConfigDataType = '';
  protected $buildType = Build::class;
  protected $buildDataType = '';
  
  public $createTime;
  
  public $description;
  
  public $disabled;
  
  public $eventType;
  
  public $filename;
  
  public $filter;
  protected $gitFileSourceType = GitFileSource::class;
  protected $gitFileSourceDataType = '';
  protected $githubType = GitHubEventsConfig::class;
  protected $githubDataType = '';
  protected $gitlabEnterpriseEventsConfigType = GitLabEventsConfig::class;
  protected $gitlabEnterpriseEventsConfigDataType = '';
  
  public $id;
  
  public $ignoredFiles;
  
  public $includeBuildLogs;
  
  public $includedFiles;
  
  public $name;
  protected $pubsubConfigType = PubsubConfig::class;
  protected $pubsubConfigDataType = '';
  protected $repositoryEventConfigType = RepositoryEventConfig::class;
  protected $repositoryEventConfigDataType = '';
  
  public $resourceName;
  
  public $serviceAccount;
  protected $sourceToBuildType = GitRepoSource::class;
  protected $sourceToBuildDataType = '';
  
  public $substitutions;
  
  public $tags;
  protected $triggerTemplateType = RepoSource::class;
  protected $triggerTemplateDataType = '';
  protected $webhookConfigType = WebhookConfig::class;
  protected $webhookConfigDataType = '';

  
  public function setApprovalConfig(ApprovalConfig $approvalConfig)
  {
    $this->approvalConfig = $approvalConfig;
  }
  
  public function getApprovalConfig()
  {
    return $this->approvalConfig;
  }
  
  public function setAutodetect($autodetect)
  {
    $this->autodetect = $autodetect;
  }
  
  public function getAutodetect()
  {
    return $this->autodetect;
  }
  
  public function setBitbucketServerTriggerConfig(BitbucketServerTriggerConfig $bitbucketServerTriggerConfig)
  {
    $this->bitbucketServerTriggerConfig = $bitbucketServerTriggerConfig;
  }
  
  public function getBitbucketServerTriggerConfig()
  {
    return $this->bitbucketServerTriggerConfig;
  }
  
  public function setBuild(Build $build)
  {
    $this->build = $build;
  }
  
  public function getBuild()
  {
    return $this->build;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  
  public function getDisabled()
  {
    return $this->disabled;
  }
  
  public function setEventType($eventType)
  {
    $this->eventType = $eventType;
  }
  
  public function getEventType()
  {
    return $this->eventType;
  }
  
  public function setFilename($filename)
  {
    $this->filename = $filename;
  }
  
  public function getFilename()
  {
    return $this->filename;
  }
  
  public function setFilter($filter)
  {
    $this->filter = $filter;
  }
  
  public function getFilter()
  {
    return $this->filter;
  }
  
  public function setGitFileSource(GitFileSource $gitFileSource)
  {
    $this->gitFileSource = $gitFileSource;
  }
  
  public function getGitFileSource()
  {
    return $this->gitFileSource;
  }
  
  public function setGithub(GitHubEventsConfig $github)
  {
    $this->github = $github;
  }
  
  public function getGithub()
  {
    return $this->github;
  }
  
  public function setGitlabEnterpriseEventsConfig(GitLabEventsConfig $gitlabEnterpriseEventsConfig)
  {
    $this->gitlabEnterpriseEventsConfig = $gitlabEnterpriseEventsConfig;
  }
  
  public function getGitlabEnterpriseEventsConfig()
  {
    return $this->gitlabEnterpriseEventsConfig;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setIgnoredFiles($ignoredFiles)
  {
    $this->ignoredFiles = $ignoredFiles;
  }
  
  public function getIgnoredFiles()
  {
    return $this->ignoredFiles;
  }
  
  public function setIncludeBuildLogs($includeBuildLogs)
  {
    $this->includeBuildLogs = $includeBuildLogs;
  }
  
  public function getIncludeBuildLogs()
  {
    return $this->includeBuildLogs;
  }
  
  public function setIncludedFiles($includedFiles)
  {
    $this->includedFiles = $includedFiles;
  }
  
  public function getIncludedFiles()
  {
    return $this->includedFiles;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPubsubConfig(PubsubConfig $pubsubConfig)
  {
    $this->pubsubConfig = $pubsubConfig;
  }
  
  public function getPubsubConfig()
  {
    return $this->pubsubConfig;
  }
  
  public function setRepositoryEventConfig(RepositoryEventConfig $repositoryEventConfig)
  {
    $this->repositoryEventConfig = $repositoryEventConfig;
  }
  
  public function getRepositoryEventConfig()
  {
    return $this->repositoryEventConfig;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setSourceToBuild(GitRepoSource $sourceToBuild)
  {
    $this->sourceToBuild = $sourceToBuild;
  }
  
  public function getSourceToBuild()
  {
    return $this->sourceToBuild;
  }
  
  public function setSubstitutions($substitutions)
  {
    $this->substitutions = $substitutions;
  }
  
  public function getSubstitutions()
  {
    return $this->substitutions;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setTriggerTemplate(RepoSource $triggerTemplate)
  {
    $this->triggerTemplate = $triggerTemplate;
  }
  
  public function getTriggerTemplate()
  {
    return $this->triggerTemplate;
  }
  
  public function setWebhookConfig(WebhookConfig $webhookConfig)
  {
    $this->webhookConfig = $webhookConfig;
  }
  
  public function getWebhookConfig()
  {
    return $this->webhookConfig;
  }
}


class_alias(BuildTrigger::class, 'Google_Service_CloudBuild_BuildTrigger');
