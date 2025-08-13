<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Observers\UserObserver;
use App\Models\User;
use App\Repositories\Eloquent\EloquentCustomExamQuestionRepository;
use App\Repositories\Eloquent\ExamQuestionRepository;
use App\Repositories\Eloquent\SubjectExamRepository;
use App\Repositories\Interfaces\UserPathRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use App\Repositories\Eloquent\UserRepository;
use App\Repositories\Eloquent\UserPathRepository;
use App\Repositories\Interfaces\SubjectExamRepositoryInterface;
use App\Services\AuthService;
use App\Repositories\Interfaces\SubjectRepositoryInterface;
use App\Repositories\Eloquent\SubjectRepository;
use App\Repositories\Interfaces\QuestionRepositoryInterface;
use App\Repositories\Eloquent\QuestionRepository;
use App\Repositories\Interfaces\CustomExamQuestionRepositoryInterface;
use App\Repositories\Interfaces\ExamQuestionRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);

        $this->app->singleton(AuthService::class, function ($app) {
            return new AuthService($app->make(UserRepositoryInterface::class));
        });
        $this->app->bind(
            UserPathRepositoryInterface::class,
            UserPathRepository::class
        );

        $this->app->bind(SubjectExamRepositoryInterface::class, SubjectExamRepository::class);
        $this->app->bind(SubjectRepositoryInterface::class, SubjectRepository::class);
        $this->app->bind(ExamQuestionRepositoryInterface::class, ExamQuestionRepository::class);
        $this->app->bind(
            CustomExamQuestionRepositoryInterface::class,
            EloquentCustomExamQuestionRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        User::observe(UserObserver::class);
    }
}
