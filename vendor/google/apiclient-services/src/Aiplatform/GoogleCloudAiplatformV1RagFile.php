<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1RagFile extends \Google\Model
{
  
  public $createTime;
  
  public $description;
  protected $directUploadSourceType = GoogleCloudAiplatformV1DirectUploadSource::class;
  protected $directUploadSourceDataType = '';
  
  public $displayName;
  protected $fileStatusType = GoogleCloudAiplatformV1FileStatus::class;
  protected $fileStatusDataType = '';
  protected $gcsSourceType = GoogleCloudAiplatformV1GcsSource::class;
  protected $gcsSourceDataType = '';
  protected $googleDriveSourceType = GoogleCloudAiplatformV1GoogleDriveSource::class;
  protected $googleDriveSourceDataType = '';
  protected $jiraSourceType = GoogleCloudAiplatformV1JiraSource::class;
  protected $jiraSourceDataType = '';
  
  public $name;
  protected $sharePointSourcesType = GoogleCloudAiplatformV1SharePointSources::class;
  protected $sharePointSourcesDataType = '';
  protected $slackSourceType = GoogleCloudAiplatformV1SlackSource::class;
  protected $slackSourceDataType = '';
  
  public $updateTime;
  
  public $userMetadata;

  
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
  
  public function setDirectUploadSource(GoogleCloudAiplatformV1DirectUploadSource $directUploadSource)
  {
    $this->directUploadSource = $directUploadSource;
  }
  
  public function getDirectUploadSource()
  {
    return $this->directUploadSource;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFileStatus(GoogleCloudAiplatformV1FileStatus $fileStatus)
  {
    $this->fileStatus = $fileStatus;
  }
  
  public function getFileStatus()
  {
    return $this->fileStatus;
  }
  
  public function setGcsSource(GoogleCloudAiplatformV1GcsSource $gcsSource)
  {
    $this->gcsSource = $gcsSource;
  }
  
  public function getGcsSource()
  {
    return $this->gcsSource;
  }
  
  public function setGoogleDriveSource(GoogleCloudAiplatformV1GoogleDriveSource $googleDriveSource)
  {
    $this->googleDriveSource = $googleDriveSource;
  }
  
  public function getGoogleDriveSource()
  {
    return $this->googleDriveSource;
  }
  
  public function setJiraSource(GoogleCloudAiplatformV1JiraSource $jiraSource)
  {
    $this->jiraSource = $jiraSource;
  }
  
  public function getJiraSource()
  {
    return $this->jiraSource;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setSharePointSources(GoogleCloudAiplatformV1SharePointSources $sharePointSources)
  {
    $this->sharePointSources = $sharePointSources;
  }
  
  public function getSharePointSources()
  {
    return $this->sharePointSources;
  }
  
  public function setSlackSource(GoogleCloudAiplatformV1SlackSource $slackSource)
  {
    $this->slackSource = $slackSource;
  }
  
  public function getSlackSource()
  {
    return $this->slackSource;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
  
  public function setUserMetadata($userMetadata)
  {
    $this->userMetadata = $userMetadata;
  }
  
  public function getUserMetadata()
  {
    return $this->userMetadata;
  }
}


class_alias(GoogleCloudAiplatformV1RagFile::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1RagFile');
