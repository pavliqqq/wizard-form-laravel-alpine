import intlTelInput from 'intl-tel-input';
import 'intl-tel-input/build/css/intlTelInput.css';
import {camelToSnake} from "../../../helpers/caseConverter.js";

document.addEventListener('alpine:init', () => {
    Alpine.data('countryPhoneInput', ({
                                          name = '',
                                          country = '',
                                          countries = [],
                                          countryPhoneInputClass = '',
                                          autocomplete = 'off'
                                      }) => ({
        name: name,
        snakeCaseName: camelToSnake(name),
        type: 'tel',
        iti: null,
        countryPhoneInputClass: countryPhoneInputClass || 'border p-2 rounded w-full outline-none focus-within:border-gray-800 focus:border-gray-800',
        autocomplete: autocomplete,
        init() {
            const input = document.querySelector("#phoneInput");

            this.$watch('countries', (newCountries) => {
                if (newCountries.length > 0) {
                    this.iti = intlTelInput(input, {
                        initialCountry: country || "auto",
                        geoIpLookup: callback => {
                            fetch("https://ipapi.co/json")
                                .then(res => res.json())
                                .then(data => callback(data.country_code))
                                .catch(() => callback("us"));
                        },
                        onlyCountries: newCountries,
                        loadUtils: () => import("intl-tel-input/utils"),
                    });

                    input.addEventListener("countrychange", () => {
                        const countryIso2 = this.iti.getSelectedCountryData().iso2;

                        this.$dispatch('country-selected', countryIso2);
                    })
                }
            })
        },
        getSelectedCountry() {
            if (this.iti) {
                return this.iti.getSelectedCountryData();
            }
            return null;
        }
    }));
});

