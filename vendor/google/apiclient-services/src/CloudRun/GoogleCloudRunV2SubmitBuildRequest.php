<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2SubmitBuildRequest extends \Google\Collection
{
  
  public const RELEASE_TRACK_LAUNCH_STAGE_UNSPECIFIED = 'LAUNCH_STAGE_UNSPECIFIED';
  
  public const RELEASE_TRACK_UNIMPLEMENTED = 'UNIMPLEMENTED';
  
  public const RELEASE_TRACK_PRELAUNCH = 'PRELAUNCH';
  
  public const RELEASE_TRACK_EARLY_ACCESS = 'EARLY_ACCESS';
  
  public const RELEASE_TRACK_ALPHA = 'ALPHA';
  
  public const RELEASE_TRACK_BETA = 'BETA';
  
  public const RELEASE_TRACK_GA = 'GA';
  
  public const RELEASE_TRACK_DEPRECATED = 'DEPRECATED';
  protected $collection_key = 'tags';
  protected $buildpackBuildType = GoogleCloudRunV2BuildpacksBuild::class;
  protected $buildpackBuildDataType = '';
  
  public $client;
  protected $dockerBuildType = GoogleCloudRunV2DockerBuild::class;
  protected $dockerBuildDataType = '';
  
  public $imageUri;
  
  public $machineType;
  
  public $releaseTrack;
  
  public $serviceAccount;
  protected $storageSourceType = GoogleCloudRunV2StorageSource::class;
  protected $storageSourceDataType = '';
  
  public $tags;
  
  public $workerPool;

  
  public function setBuildpackBuild(GoogleCloudRunV2BuildpacksBuild $buildpackBuild)
  {
    $this->buildpackBuild = $buildpackBuild;
  }
  
  public function getBuildpackBuild()
  {
    return $this->buildpackBuild;
  }
  
  public function setClient($client)
  {
    $this->client = $client;
  }
  
  public function getClient()
  {
    return $this->client;
  }
  
  public function setDockerBuild(GoogleCloudRunV2DockerBuild $dockerBuild)
  {
    $this->dockerBuild = $dockerBuild;
  }
  
  public function getDockerBuild()
  {
    return $this->dockerBuild;
  }
  
  public function setImageUri($imageUri)
  {
    $this->imageUri = $imageUri;
  }
  
  public function getImageUri()
  {
    return $this->imageUri;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
  
  public function setReleaseTrack($releaseTrack)
  {
    $this->releaseTrack = $releaseTrack;
  }
  
  public function getReleaseTrack()
  {
    return $this->releaseTrack;
  }
  
  public function setServiceAccount($serviceAccount)
  {
    $this->serviceAccount = $serviceAccount;
  }
  
  public function getServiceAccount()
  {
    return $this->serviceAccount;
  }
  
  public function setStorageSource(GoogleCloudRunV2StorageSource $storageSource)
  {
    $this->storageSource = $storageSource;
  }
  
  public function getStorageSource()
  {
    return $this->storageSource;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setWorkerPool($workerPool)
  {
    $this->workerPool = $workerPool;
  }
  
  public function getWorkerPool()
  {
    return $this->workerPool;
  }
}


class_alias(GoogleCloudRunV2SubmitBuildRequest::class, 'Google_Service_CloudRun_GoogleCloudRunV2SubmitBuildRequest');
