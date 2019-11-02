@component('mail::message')
    Шановна {{ $community->head_ful_name }}.
    Запрошуємо Вашу громаду {{ $community->title }} приєднатись до нашого проекту Грантосфера.
    Реєстрація видбудеться за посиланням:
@component('mail::button', ['url' => route('frontend.registration', ['hash' => $community->activation_hash])])
