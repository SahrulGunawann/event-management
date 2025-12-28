<?php


namespace Google\Service\Dataproc\Resource;

use Google\Service\Dataproc\AccessSparkApplicationEnvironmentInfoResponse;
use Google\Service\Dataproc\AccessSparkApplicationJobResponse;
use Google\Service\Dataproc\AccessSparkApplicationResponse;
use Google\Service\Dataproc\AccessSparkApplicationSqlQueryResponse;
use Google\Service\Dataproc\AccessSparkApplicationSqlSparkPlanGraphResponse;
use Google\Service\Dataproc\AccessSparkApplicationStageAttemptResponse;
use Google\Service\Dataproc\AccessSparkApplicationStageRddOperationGraphResponse;
use Google\Service\Dataproc\SearchSparkApplicationExecutorStageSummaryResponse;
use Google\Service\Dataproc\SearchSparkApplicationExecutorsResponse;
use Google\Service\Dataproc\SearchSparkApplicationJobsResponse;
use Google\Service\Dataproc\SearchSparkApplicationSqlQueriesResponse;
use Google\Service\Dataproc\SearchSparkApplicationStageAttemptTasksResponse;
use Google\Service\Dataproc\SearchSparkApplicationStageAttemptsResponse;
use Google\Service\Dataproc\SearchSparkApplicationStagesResponse;
use Google\Service\Dataproc\SearchSparkApplicationsResponse;
use Google\Service\Dataproc\SummarizeSparkApplicationExecutorsResponse;
use Google\Service\Dataproc\SummarizeSparkApplicationJobsResponse;
use Google\Service\Dataproc\SummarizeSparkApplicationStageAttemptTasksResponse;
use Google\Service\Dataproc\SummarizeSparkApplicationStagesResponse;
use Google\Service\Dataproc\WriteSparkApplicationContextRequest;
use Google\Service\Dataproc\WriteSparkApplicationContextResponse;


class ProjectsLocationsBatchesSparkApplications extends \Google\Service\Resource
{
  
  public function access($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('access', [$params], AccessSparkApplicationResponse::class);
  }
  
  public function accessEnvironmentInfo($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessEnvironmentInfo', [$params], AccessSparkApplicationEnvironmentInfoResponse::class);
  }
  
  public function accessJob($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessJob', [$params], AccessSparkApplicationJobResponse::class);
  }
  
  public function accessSqlPlan($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessSqlPlan', [$params], AccessSparkApplicationSqlSparkPlanGraphResponse::class);
  }
  
  public function accessSqlQuery($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessSqlQuery', [$params], AccessSparkApplicationSqlQueryResponse::class);
  }
  
  public function accessStageAttempt($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessStageAttempt', [$params], AccessSparkApplicationStageAttemptResponse::class);
  }
  
  public function accessStageRddGraph($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('accessStageRddGraph', [$params], AccessSparkApplicationStageRddOperationGraphResponse::class);
  }
  
  public function search($parent, $optParams = [])
  {
    $params = ['parent' => $parent];
    $params = array_merge($params, $optParams);
    return $this->call('search', [$params], SearchSparkApplicationsResponse::class);
  }
  
  public function searchExecutorStageSummary($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchExecutorStageSummary', [$params], SearchSparkApplicationExecutorStageSummaryResponse::class);
  }
  
  public function searchExecutors($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchExecutors', [$params], SearchSparkApplicationExecutorsResponse::class);
  }
  
  public function searchJobs($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchJobs', [$params], SearchSparkApplicationJobsResponse::class);
  }
  
  public function searchSqlQueries($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchSqlQueries', [$params], SearchSparkApplicationSqlQueriesResponse::class);
  }
  
  public function searchStageAttemptTasks($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchStageAttemptTasks', [$params], SearchSparkApplicationStageAttemptTasksResponse::class);
  }
  
  public function searchStageAttempts($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchStageAttempts', [$params], SearchSparkApplicationStageAttemptsResponse::class);
  }
  
  public function searchStages($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('searchStages', [$params], SearchSparkApplicationStagesResponse::class);
  }
  
  public function summarizeExecutors($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('summarizeExecutors', [$params], SummarizeSparkApplicationExecutorsResponse::class);
  }
  
  public function summarizeJobs($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('summarizeJobs', [$params], SummarizeSparkApplicationJobsResponse::class);
  }
  
  public function summarizeStageAttemptTasks($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('summarizeStageAttemptTasks', [$params], SummarizeSparkApplicationStageAttemptTasksResponse::class);
  }
  
  public function summarizeStages($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('summarizeStages', [$params], SummarizeSparkApplicationStagesResponse::class);
  }
  
  public function write($name, WriteSparkApplicationContextRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('write', [$params], WriteSparkApplicationContextResponse::class);
  }
}


class_alias(ProjectsLocationsBatchesSparkApplications::class, 'Google_Service_Dataproc_Resource_ProjectsLocationsBatchesSparkApplications');
