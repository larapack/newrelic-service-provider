> [!NOTE]
> **This project is archived.** 👋
>
> If you still need it, the whole package is a single `newrelic_set_appname(request()->getHost())` call you can drop into your own `AppServiceProvider`. The code stays here, read-only, for anyone who wants to look back or fork it.
>
> A big thank you to everyone who used it, reported issues and contributed over the years. 💛

# NewRelic Service Provider
This service provider set the NewRelic Application Name to be equals to the Domain Name.

Install running
```
composer require larapack/newrelic-service-provider
```

Then add the service provider to your application providers 
```
'providers' => [
    // Laravel Providers...
    // ...
    
    // Package Providers...
    Larapack\NewRelicServiceProvider\ServiceProvider::class,
    
    // Application Providers...
    // ...
]
```

Then your good to go!
