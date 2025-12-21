<?php


namespace Google\Service\Dataproc\Resource;

use Google\Service\Dataproc\AccessSessionSparkApplicationEnvironmentInfoResponse;
use Google\Service\Dataproc\AccessSessionSparkApplicationJobResponse;
use Google\Service\Dataproc\AccessSessionSparkApplicationResponse;
use Google\Service\Dataproc\AccessSessionSparkApplicationSqlQueryResponse;
use Google\Service\Dataproc\AccessSessionSparkApplicationSqlSparkPlanGraphResponse;
use Google\Service\Dataproc\AccessSessionSparkApplicationStageAttemptResponse;
use Google\Service\Dataproc\AccessSessionSparkApplicationStageRddOperationGraphResponse;
use Google\Service\Dataproc\SearchSessionSparkApplicationExecutorStageSummaryResponse;
use Google\Service\Dataproc\SearchSessionSparkApplicationExecutorsResponse;
use Google\Service\Dataproc\SearchSessionSparkApplicationJobsResponse;
use Google\Service\Dataproc\SearchSessionSparkApplicationSqlQueriesResponse;
use Google\Service\Dataproc\SearchSessionSparkApplicationStageAttemptTasksResponse;
use Google\Service\Dataproc\SearchSessionSparkApplicationStageAttemptsResponse;
use Google\Service\Dataproc\SearchSessionSparkApplicationStagesResponse;
use Google\Service\Dataproc\SearchSessionSparkApplicationsResponse;
use Google\Service\Dataproc\SummarizeSessionSparkApplicationExecutorsResponse;
use Google\Service\Dataproc\SummarizeSessionSparkApplicationJobsResponse;
use Google\Service\Dataproc\SummarizeSessionSparkApplicationStageAttemptTasksResponse;
use Google\Service\Dataproc\SummarizeSessionSparkApplicationStagesResponse;
use Google\Service\Dataproc\WriteSessionSparkApplicationContextRequest;
use Google\Service\Dataproc\WriteSessionSparkApplicationContextResponse;


class ProjectsLocationsSessionsSparkApplications extends \Google\Service\Resource
{
  
  public function access($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('access', [$params], AccessSessionSparkApplicationResponse::class);
  }
  
  public function accessEnvironmentInfo($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessEnvironmentInfo', [$params], AccessSessionSparkApplicationEnvironmentInfoResponse::class);
  }
  
  public function accessJob($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessJob', [$params], AccessSessionSparkApplicationJobResponse::class);
  }
  
  public function accessSqlPlan($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessSqlPlan', [$params], AccessSessionSparkApplicationSqlSparkPlanGraphResponse::class);
  }
  
  public function accessSqlQuery($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessSqlQuery', [$params], AccessSessionSparkApplicationSqlQueryResponse::class);
  }
  
  public function accessStageAttempt($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessStageAttempt', [$params], AccessSessionSparkApplicationStageAttemptResponse::class);
  }
  
  public function accessStageRddGraph($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessStageRddGraph', [$params], AccessSessionSparkApplicationStageRddOperationGraphResponse::class);
  }
  
  public function search($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchSessionSparkApplicationsResponse::class);
  }
  
  public function searchExecutorStageSummary($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchExecutorStageSummary', [$params], SearchSessionSparkApplicationExecutorStageSummaryResponse::class);
  }
  
  public function searchExecutors($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchExecutors', [$params], SearchSessionSparkApplicationExecutorsResponse::class);
  }
  
  public function searchJobs($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchJobs', [$params], SearchSessionSparkApplicationJobsResponse::class);
  }
  
  public function searchSqlQueries($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchSqlQueries', [$params], SearchSessionSparkApplicationSqlQueriesResponse::class);
  }
  
  public function searchStageAttemptTasks($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchStageAttemptTasks', [$params], SearchSessionSparkApplicationStageAttemptTasksResponse::class);
  }
  
  public function searchStageAttempts($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchStageAttempts', [$params], SearchSessionSparkApplicationStageAttemptsResponse::class);
  }
  
  public function searchStages($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchStages', [$params], SearchSessionSparkApplicationStagesResponse::class);
  }
  
  public function summarizeExecutors($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('summarizeExecutors', [$params], SummarizeSessionSparkApplicationExecutorsResponse::class);
  }
  
  public function summarizeJobs($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('summarizeJobs', [$params], SummarizeSessionSparkApplicationJobsResponse::class);
  }
  
  public function summarizeStageAttemptTasks($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('summarizeStageAttemptTasks', [$params], SummarizeSessionSparkApplicationStageAttemptTasksResponse::class);
  }
  
  public function summarizeStages($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('summarizeStages', [$params], SummarizeSessionSparkApplicationStagesResponse::class);
  }
  
  public function write($name, WriteSessionSparkApplicationContextRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('write', [$params], WriteSessionSparkApplicationContextResponse::class);
  }
}


class_alias(ProjectsLocationsSessionsSparkApplications::class, 'Google_Service_Dataproc_Resource_ProjectsLocationsSessionsSparkApplications');
